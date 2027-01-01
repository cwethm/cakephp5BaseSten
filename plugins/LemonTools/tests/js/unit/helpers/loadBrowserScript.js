import { resolve } from 'node:path';
import { pathToFileURL } from 'node:url';

export async function loadBrowserScript(relativePath) {
  const absolute = resolve(process.cwd(), relativePath);
  const url = pathToFileURL(absolute).href;

  return import(`${url}?v=${Date.now()}-${Math.random()}`);
}
