// Assemble rapport/chapitres/*.md (ordre numérique) dans rapport/rapport.md
const fs = require('fs');
const path = require('path');
const dir = path.join(__dirname, 'chapitres');
const files = fs.readdirSync(dir)
  .filter(f => /^\d+ - .*\.md$/.test(f))
  .sort((a, b) => parseInt(a) - parseInt(b));
const out = ['# Rapport de Projet : Gestion de Freelances', '']
  .concat(files.map(f => fs.readFileSync(path.join(dir, f), 'utf8').trim()))
  .join('\n\n---\n\n') + '\n';
fs.writeFileSync(path.join(__dirname, 'rapport.md'), out);
console.log(files.length + ' chapitres -> rapport.md');
