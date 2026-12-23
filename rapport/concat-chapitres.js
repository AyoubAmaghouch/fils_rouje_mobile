const fs = require('node:fs');
const path = require('node:path');

const chaptersDirectory = path.join(__dirname, 'chapitres');
const outputFile = path.join(__dirname, 'rapport.md');

const chapters = fs.readdirSync(chaptersDirectory)
  .filter((file) => file.endsWith('.md'))
  .sort((left, right) => left.localeCompare(right, 'fr', { numeric: true }))
  .map((file) => fs.readFileSync(path.join(chaptersDirectory, file), 'utf8').trim());

if (chapters.length === 0) {
  throw new Error(`Aucun chapitre Markdown trouvé dans ${chaptersDirectory}`);
}

const report = [
  '# Rapport de projet - Gestion de Freelances',
  '',
  ...chapters.flatMap((chapter) => [chapter, '']),
].join('\n');

fs.writeFileSync(outputFile, report, 'utf8');
console.log(`Rapport généré : ${outputFile}`);
