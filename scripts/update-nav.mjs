#!/usr/bin/env node
/** Update nav in core pages to match generate-pages nav. */

import fs from "fs";
import path from "path";
import { fileURLToPath } from "url";
import { navPrimary, navDrawer, ROOT } from "./generate-pages.mjs";

const TARGETS = [
  { file: "index.html", activeKey: "" },
  { file: "Contact.html", activeKey: "contact" },
  { file: "Team.html", activeKey: "team" },
  { file: "Resources.html", activeKey: "resources" },
  { file: "template.html", activeKey: "none" },
];

function replaceNav(html, activeKey) {
  const primary = navPrimary(activeKey);
  const drawer = navDrawer(activeKey);

  const primaryRe = /<nav class="nav-primary"[\s\S]*?<\/nav>/;
  const drawerRe = /<nav class="nav-drawer"[\s\S]*?<\/nav>/;

  if (!primaryRe.test(html)) throw new Error("nav-primary not found");
  if (!drawerRe.test(html)) throw new Error("nav-drawer not found");

  let next = html.replace(primaryRe, primary.trim());
  next = next.replace(drawerRe, drawer.trim());
  return next;
}

function main() {
  for (const { file, activeKey } of TARGETS) {
    const filePath = path.join(ROOT, file);
    const html = fs.readFileSync(filePath, "utf8");
    const updated = replaceNav(html, activeKey);
    fs.writeFileSync(filePath, updated, "utf8");
    console.log("Updated nav in", file);
  }
}

main();
