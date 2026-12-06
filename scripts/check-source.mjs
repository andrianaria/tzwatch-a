import assert from 'node:assert/strict';
import { readdirSync, readFileSync } from 'node:fs';
import { dirname, join, relative, resolve, sep } from 'node:path';
import { fileURLToPath } from 'node:url';
import { spawnSync } from 'node:child_process';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const skipped = new Set(['.git', 'node_modules', 'vendor', '.idea', '.vscode']);
const files = [];
function visit(directory) {
    for (const entry of readdirSync(directory, { withFileTypes: true })) {
        if (entry.isDirectory() && skipped.has(entry.name)) continue;
        const absolute = join(directory, entry.name);
        if (entry.isDirectory()) visit(absolute);
        else files.push(relative(root, absolute).split(sep).join('/'));
    }
}
visit(root);
files.sort();

const forbiddenNames = /(^|\/)(?:\.env[^/]*|AGENTS\.md|SKILL\.md|\.github|skills|workflows|\.agents)(?:\/|$)/;
const artifactExtensions = /\.(?:png|jpe?g|gif|webp|ico|ttf|woff2?|eot|pdf|csv|tsv|xlsx?|db|sqlite\d?|pem|key|p12|pfx|zip|log)$/i;
for (const file of files) {
    assert(!forbiddenNames.test(file), `Excluded distribution path: ${file}`);
    assert(!artifactExtensions.test(file), `Runtime data or binary artifact: ${file}`);
    if (/^(?:storage|bootstrap\/cache)\//.test(file)) {
        assert(file.endsWith('/.gitignore'), `Generated runtime file: ${file}`);
    }
}

const jsonFiles = files.filter(file => file.endsWith('.json') || file === 'composer.lock');
for (const file of jsonFiles) JSON.parse(readFileSync(join(root, file), 'utf8'));
const manifest = JSON.parse(readFileSync(join(root, 'package.json'), 'utf8'));
const lock = JSON.parse(readFileSync(join(root, 'package-lock.json'), 'utf8'));
assert.equal(lock.name, manifest.name);
assert.equal(lock.version, manifest.version);
assert.equal(lock.packages[''].name, manifest.name);
assert.equal(lock.packages[''].license, manifest.license);
assert.deepEqual(lock.packages[''].dependencies, manifest.dependencies);
assert.deepEqual(lock.packages[''].devDependencies, manifest.devDependencies);

function checkCommand(command, args, label) {
    const result = spawnSync(command, args, { cwd: root, encoding: 'utf8' });
    assert(!result.error, `${label}: executable unavailable`);
    assert.equal(result.status, 0, `${label} failed:\n${result.stderr || result.stdout}`);
}
const phpFiles = files.filter(file => file.endsWith('.php') || file === 'artisan');
for (const file of phpFiles) checkCommand('php', ['-l', file], `PHP syntax ${file}`);
const jsFiles = files.filter(file => /\.(?:js|mjs)$/.test(file));
for (const file of jsFiles) checkCommand(process.execPath, ['--check', file], `JavaScript syntax ${file}`);

const views = files.filter(file => file.startsWith('resources/views/'));
for (const file of views) {
    const contents = readFileSync(join(root, file), 'utf8');
    assert(!/\/media\//i.test(contents), `Removed bundled media reference: ${file}`);
}
assert(readFileSync(join(root, 'config/app.php'), 'utf8').includes("'timezone' => 'UTC'"));

const sourceRoots = new Set(['app', 'bootstrap', 'config', 'database', 'public', 'resources', 'routes']);
const counts = {};
for (const file of files) {
    const directory = file.split('/')[0];
    if (!sourceRoots.has(directory) || !/\.(?:php|js|css)$/.test(file)) continue;
    if (file.startsWith('resources/views/vendor/')) continue;
    const contents = readFileSync(join(root, file), 'utf8')
        .replace(/\/\*[\s\S]*?\*\//g, '')
        .replace(/<!--(?!\[if)[\s\S]*?-->/g, '')
        .replace(/\{\{--[\s\S]*?--\}\}/g, '');
    const lines = contents.split(/\r?\n/).filter(line => line.trim() && !line.trim().startsWith('//')).length;
    counts[directory] = (counts[directory] || 0) + lines;
}
console.log(`Validated ${jsonFiles.length} JSON files, ${phpFiles.length} PHP files and ${jsFiles.length} JavaScript files.`);
console.log('Distribution membership and display-brand checks passed.');
console.log(`Nonblank/noncomment source lines (scaffolding included): ${JSON.stringify(counts)}`);
console.log(`Total: ${Object.values(counts).reduce((sum, count) => sum + count, 0)}; tests, notices and published vendor views excluded.`);
