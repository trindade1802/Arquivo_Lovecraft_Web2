import { mkdir, readFile, writeFile, copyFile } from 'node:fs/promises';
import { resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('../', import.meta.url));
const destination = resolve(root, 'public/vendor');
await mkdir(destination, { recursive: true });
const fonts = [
  ['cormorant-garamond', '400-normal'], ['cormorant-garamond', '500-italic'],
  ['cormorant-garamond', '600-normal'], ['inter', '400-normal'], ['inter', '500-normal'], ['inter', '600-normal'],
];
for (const [family, variant] of fonts) {
  const filename = `${family}-latin-${variant}.woff2`;
  await copyFile(resolve(root, `node_modules/@fontsource/${family}/files/${filename}`), resolve(destination, filename));
}
for (const family of ['cormorant-garamond', 'inter']) {
  await copyFile(resolve(root, `node_modules/@fontsource/${family}/LICENSE`), resolve(destination, `${family}-LICENSE.txt`));
}
const names = ['orbit', 'book-open', 'library', 'eye', 'sparkles', 'menu', 'x', 'user-round', 'arrow-up', 'search', 'feather', 'bookmark', 'house', 'mail', 'film'];
const symbols = [];
for (const name of names) {
  const original = await readFile(resolve(root, `node_modules/lucide-static/icons/${name}.svg`), 'utf8');
  const inner = original.match(/<svg\b[^>]*>([\s\S]*?)<\/svg>/)[1];
  symbols.push(`<symbol id="${name}" viewBox="0 0 24 24">${inner}</symbol>`);
}
await writeFile(resolve(destination, 'lucide.svg'), `<svg xmlns="http://www.w3.org/2000/svg">${symbols.join('\n')}</svg>`);
await copyFile(resolve(root, 'node_modules/lucide-static/LICENSE'), resolve(destination, 'lucide-LICENSE.txt'));
console.log('Fontes locais e sprite Lucide preparados.');
