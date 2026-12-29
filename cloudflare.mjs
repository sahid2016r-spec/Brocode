import { DurableObject } from "cloudflare:workers";

export class Inbox extends DurableObject {
  async save(data, hash) {
    const sql = this.ctx.storage.sql;
    sql.exec("CREATE TABLE IF NOT EXISTS enquiries (ref TEXT PRIMARY KEY, created INTEGER, sender TEXT, details TEXT)");
    const now = Date.now();
    sql.exec("UPDATE enquiries SET sender=NULL WHERE sender IS NOT NULL AND created < ?", now-3600000);
    if (sql.exec("SELECT count(*) AS n FROM enquiries WHERE sender=?", hash).one().n >= 5) return null;
    const ref = crypto.randomUUID();
    sql.exec("INSERT INTO enquiries VALUES (?,?,?,?)", ref, now, hash, JSON.stringify(data));
    return ref;
  }
}

export default {
  async fetch(request, env) {
    const url = new URL(request.url);
    if (request.method === "POST" && url.pathname === "/contact") {
      if (request.headers.get("Origin") !== url.origin) return new Response("Invalid origin", {status:403});
      if (!request.headers.get("Content-Type")?.startsWith("application/x-www-form-urlencoded") ||
          Number(request.headers.get("Content-Length") || Infinity) > 80000)
        return new Response("Invalid form", {status:400});
      const form = new URLSearchParams(await request.text());
      const read = key => (form.get(key) || "").trim();
      const data = Object.fromEntries(["name","email","phone","service","budget","message"].map(k=>[k,read(k)]));
      const {name,email,phone,service,budget,message} = data;
      if (read("company_url") || read("consent") !== "yes" || name.length<2 || name.length>100 ||
          email.length>254 || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email) ||
          (phone && !/^[+0-9 ()-]{7,25}$/.test(phone)) || message.length<20 || message.length>5000 ||
          !["website","ecommerce","pos","both","webapp","other"].includes(service) ||
          !["discuss","under100","100to250","250to500","500plus"].includes(budget))
        return new Response("Please go back and check your enquiry details.", {status:400});
      const ip = request.headers.get("CF-Connecting-IP") || "unknown";
      const hash = await crypto.subtle.digest("SHA-256", new TextEncoder().encode(ip));
      const ref = await env.INBOX.getByName("website").save(data,hash);
      if (!ref) return new Response("Please try again in an hour.", {status:429});
      return Response.redirect(url.origin+"/contact?saved="+ref+"#enquiry-form",303);
    }
    const response = await env.ASSETS.fetch(request);
    if (url.pathname !== "/contact" || !response.ok) return response;
    const rewrite = new HTMLRewriter();
    const service = url.searchParams.get("service");
    if (service) rewrite.on("select[name=service] option", {element(el){
      if (el.getAttribute("value") === service) el.setAttribute("selected","");
      else el.removeAttribute("selected");
    }});
    const ref = url.searchParams.get("saved");
    if (/^[a-f0-9-]{36}$/.test(ref)) rewrite.on("form", {element(el){
      el.before('<p class="form-alert success">Your enquiry has been saved. Your reference is '+ref+'. <a href="https://wa.me/94750257785?text='+ref+'">Continue on WhatsApp</a></p>',{html:true});
    }});
    return rewrite.transform(response);
  }
};
