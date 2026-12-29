import {execFileSync} from "node:child_process";
import {cpSync, mkdirSync} from "node:fs";
mkdirSync("dist",{recursive:true});
cpSync("assets","dist/assets",{recursive:true});
cpSync("robots.txt","dist/robots.txt");
for (const page of ["index","contact","about","websites","work","pos","privacy"])
  execFileSync(process.env.PHP_BINARY || "php", ["tools/cloudflare.php",page], {stdio:"inherit"});
