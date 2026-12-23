import fs from "node:fs";
import path from "node:path";

const root = process.cwd();
const dist = path.join(root, "dist");

function copyDir(src, dest) {
  fs.mkdirSync(dest, { recursive: true });
  for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
    if (
      entry.name === "config.php" ||
      entry.name === "config.example.php" ||
      entry.name === "generate-password-hash.php"
    ) {
      continue;
    }
    const from = path.join(src, entry.name);
    const to = path.join(dest, entry.name);
    if (entry.isDirectory()) copyDir(from, to);
    else fs.copyFileSync(from, to);
  }
}

copyDir(path.join(root, "api"), path.join(dist, "api"));

console.log("Hostinger backend copied into dist/ (api)");
console.log("Blog images stay outside public_html in fixoo-private/uploads");
console.log("Keep fixoo-private/config.php outside public_html so deploys cannot wipe it");
