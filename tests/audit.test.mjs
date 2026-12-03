import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { createRequire } from 'node:module';
import { fileURLToPath, pathToFileURL } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const plugin = path.join(root, 'rentalekran-growth');
const read = (rel) => fs.readFileSync(path.join(plugin, rel), 'utf8');
const exists = (rel) => fs.existsSync(path.join(plugin, rel));

const page = read('templates/page.php');
const catalog = read('includes/catalog.php');
const seo = read('includes/seo.php');
const admin = read('includes/admin.php');
const layout = read('includes/layout.php');
const sections = read('includes/sections.php');
const geo = read('includes/geo.php');
const content = read('includes/content.php');
const contact = read('includes/contact.php');
const pluginMain = read('rentalekran-growth.php');
const planner = read('assets/planner.js');
const css = read('assets/site.css');
const products = JSON.parse(read('includes/products.json'));
const legacy = JSON.parse(read('includes/legacy-content.json'));
const keywords = JSON.parse(read('includes/keywords.json'));
const manifest = JSON.parse(read('assets/img/manifest.json'));

/* Contact form: nonce, honeypot, rate limit, mail */
assert.match(page, /\$route === 'led-ekran-teklif' \|\| \$route === 'iletisim'/);
assert.match(page, /wp_nonce_field\('rle_contact'\)/);
assert.match(page, /name="rle_contact"/);
assert.match(page, /name="rle_website"/);
assert.match(contact, /wp_verify_nonce/);
assert.match(contact, /get_transient\(\$key\)/);
assert.match(contact, /wp_mail/);
assert.match(contact, /ornek-sayfa/);
assert.match(contact, /elementor-3277/);
assert.match(contact, /rle_legacy_redirect_target/);
assert.match(contact, /dogru-led-ekrani-secme-rehberi/);
assert.match(contact, /pixel-araligi-pitch-kavrami/);
assert.match(contact, /category\//);
assert.match(seo, /wp_get_post_parent_id/);
assert.match(seo, /liquid-footer/);
assert.match(seo, /is_category\(\)/);
assert.match(seo, /dub-serisi-rental-ekran/);
assert.match(geo, /api\.indexnow\.org/);
assert.match(geo, /'host' => \$host/);
assert.match(geo, /rle_indexnow_retry/);
assert.doesNotMatch(geo, /blocking' => false/);
assert.match(read('includes/blog.php'), /speakable/);

/* Plugin wiring */
for (const inc of ['catalog', 'media', 'content', 'sections', 'seo', 'admin', 'contact', 'layout', 'blog', 'geo']) {
  assert.match(pluginMain, new RegExp(`includes/${inc}\\.php`), inc + ' is loaded');
  assert.ok(exists(`includes/${inc}.php`), inc + '.php exists');
}
for (const tpl of ['page', 'single-post', 'guides', 'corporate', 'calculator', '404']) assert.ok(exists(`templates/${tpl}.php`), tpl + ' template');
assert.match(pluginMain, /templates\/404\.php/);
assert.match(pluginMain, /RLE_VERSION/);
assert.match(pluginMain, /rle_purge_caches_on_upgrade/);
const version = pluginMain.match(/Version:\s*([\d.]+)/)[1];
assert.match(pluginMain, new RegExp(`define\\('RLE_VERSION', '${version.replace(/\./g, '\\.')}'\\)`), 'header and constant versions match');

/* Shell hygiene: third-party footer output removed, no stray legacy strings */
assert.match(layout, /rle_clean_foreign_hooks/);
assert.match(layout, /rle_late_dequeue/);
assert.doesNotMatch(page + sections, /Road Freight|ArcHub|BIGLOAD|Önceki sayfadan taşınan/);
assert.match(layout, /nav-badge/);
assert.match(layout, /led-ekran-satisi/);
assert.match(layout, /action-bar/);

/* Routes */
for (const slug of ['', 'led-ekran-kiralama', 'led-ekran-satisi', 'istanbul-led-ekran', 'led-ekran-hesaplama', 'led-ekran-sozlugu', 'sik-sorulan-sorular', 'transparan-led-ekran']) {
  assert.ok(catalog.includes(`'${slug}'=>`) || products.some((p) => p.slug === slug) || slug === '', 'route ' + slug);
}
assert.match(catalog, /rle_canonical_target/);
assert.match(seo, /rle_canonical_target\(\$route\)/);
assert.doesNotMatch(catalog, /elementor-3277'\s*;\s*\$slug/);

/* SEO + GEO */
for (const type of ['LocalBusiness', 'FAQPage', 'BreadcrumbList', "'Product'", "'Service'", "'Article'", 'WebApplication', 'DefinedTermSet', 'ContactPage', 'ItemList', 'legalName', 'contactPoint']) {
  assert.ok(seo.includes(type), 'schema includes ' + type);
}
assert.doesNotMatch(seo, /SearchAction/);
assert.doesNotMatch(seo, /aggregateRating|reviewCount|ratingValue/, 'no fabricated ratings');
assert.match(seo, /hreflang/);
assert.match(seo, /twitter:title/);
assert.match(seo, /'lastmod'/);
assert.match(seo, /liquid-/);
assert.match(seo, /metform-form/);
assert.match(geo, /llms\.txt/);
assert.match(geo, /llms-full\.txt/);
assert.match(geo, /GPTBot/);
assert.match(geo, /ClaudeBot/);
assert.match(geo, /PerplexityBot/);
assert.match(admin, /ga_id/);
assert.match(read('includes/blog.php'), /BlogPosting/);

/* Images: every referenced asset exists, no dead upload URLs */
for (const [name, entry] of Object.entries(manifest)) {
  for (const w of entry.sizes) assert.ok(exists(`assets/img/${name}-${w}.webp`), `${name}-${w}.webp`);
}
for (const key of new Set([...(page + sections + content + seo + read('templates/corporate.php')).matchAll(/rle_img(?:_url)?\('([a-z0-9-]+)'/g)].map((m) => m[1]))) {
  assert.ok(manifest[key], 'manifest has ' + key);
}
for (const key of new Set([...content.matchAll(/'img' => '([a-z0-9-]+)'/g), ...content.matchAll(/array\('([a-z0-9-]+)', '[^']+'\)/g)].map((m) => m[1]))) {
  assert.ok(manifest[key], 'content image ' + key);
}
for (const p of products) {
  assert.ok(p.image && exists(p.image), p.slug + ' image');
  assert.ok(manifest[path.basename(p.image, '.webp')], p.slug + ' manifest entry');
}
for (const [slug, entry] of Object.entries(legacy)) {
  assert.equal((entry.images || []).length, 0, slug + ' has no dead upload images');
  const keys = (entry.tables || []).map((t) => JSON.stringify(t));
  assert.equal(new Set(keys).size, keys.length, slug + ' has no duplicate tables');
}
for (const key of ['services', 'partners', 'shipment', 'case-studies', 'hakkimizda']) {
  const blob = JSON.stringify(legacy[key] || {});
  assert.doesNotMatch(blob, /Road Freight|Air Freight|ArcHub|BIGLOAD|Four Bear|Urban design/);
  assert.doesNotMatch(blob, /Firmamız Ledajans/i);
}
assert.ok(exists('assets/img/og-rental-ekran.jpg'));
assert.ok(exists('assets/rental-ekran-logo.png'), 'plugin logo asset missing');
for (const f of ['inter-latin', 'inter-tr', 'archivo-latin', 'archivo-tr']) assert.ok(exists(`assets/fonts/${f}.woff2`), f);
assert.doesNotMatch(css, /fonts\.googleapis|@import/);
assert.match(layout, /rle_font_faces/);

/* Front-end behaviour */
assert.match(planner, /\[data-rle-slider\] \.product-slider-track, \[data-lightbox-group\]/);
assert.match(css, /\.product-slider-slide\[hidden\]\{display:none\}/);
assert.match(css, /\.rle-site \.icon\{/);
const require = createRequire(import.meta.url);
const { calculate, recommendPitch, estimate } = require(path.join(plugin, 'assets/planner.js'));
assert.deepEqual(calculate(4, 3, 0.5, 0.5), { columns: 8, rows: 6, count: 48, width: 4, height: 3, area: 12 });
assert.throws(() => calculate(0, 3, 0.5, 0.5));
assert.equal(recommendPitch(3).range, 'P2.6 – P3.9');
assert.equal(recommendPitch(1).series, 'COB');
const est = estimate({ width: 4, height: 2.25, cabW: 0.5, cabH: 0.5, pitch: 2.604 });
assert.equal(est.resW, 1536);
assert.equal(est.resH, 960);
assert.equal(est.count, 40);
assert.equal(est.kg, 300);
const calcTpl = read('templates/calculator.php');
assert.match(calcTpl, /1536 × 960 px/, 'server-rendered default equals JS result');
assert.match(calcTpl, /40 kabin \(8 × 5\)/);

/* Keyword map */
assert.ok(keywords.pages['']);
assert.match(keywords.pages[''].title, /^LED Ekran \| Rental Ekran Satış ve Kiralama$/);
assert.match(keywords.pages['led-ekran-kiralama'].title, /^LED Ekran Kiralama/);
for (const slug of ['led-ekran-hesaplama', 'led-ekran-sozlugu', 'sik-sorulan-sorular']) assert.ok(keywords.pages[slug] && keywords.pages[slug].title, slug + ' keyword page');
for (const slug of ['', 'led-ekran-kiralama', 'led-ekran-satisi', 'led-ekran-fiyatlari', 'led-ekran-secim-rehberi', 'ic-mekan-dis-mekan-led-ekran', 'led-ekran-hesaplama']) {
  assert.ok((keywords.faqs[slug] || []).length >= 3 || slug === 'istanbul-led-ekran', slug + ' has FAQs');
}
for (const [slug, pageSeo] of Object.entries(keywords.pages)) {
  if (pageSeo.title) assert.ok(pageSeo.title.length <= 72, `${slug} title length ${pageSeo.title.length}`);
  if (pageSeo.description) assert.ok(pageSeo.description.length <= 175, `${slug} description length ${pageSeo.description.length}`);
}
assert.ok(Array.isArray(keywords.queue));

/* SEO automation */
assert.ok(fs.existsSync(path.join(root, 'scripts/seo-cycle.mjs')));
assert.ok(fs.existsSync(path.join(root, '.github/workflows/seo.yml')));
const posts = JSON.parse(read('includes/blog-posts.json'));
assert.ok(posts.some((p) => p.slug === 'sahne-led-ekran-kiralama'));
const { nextQueueItem, bumpSync, renderQueuedPost, replenishQueue, briefFromSeed, runCycle } = await import(pathToFileURL(path.join(root, 'scripts/seo-cycle.mjs')).href);
assert.equal(bumpSync('2.5.0'), '2.5.1');
const topics = JSON.parse(fs.readFileSync(path.join(root, 'scripts/seo-topics.json'), 'utf8'));
assert.ok(topics.length >= 10);
const unusedTopics = topics.filter((t) => !posts.some((p) => p.slug === t.slug) && !(keywords.queue || []).some((q) => q.slug === t.slug));
assert.ok(unusedTopics.length + (keywords.queue || []).length >= 4, 'at least a month of articles is queued or seeded');
const nxt = nextQueueItem(keywords, posts);
if (nxt) assert.match(renderQueuedPost(nxt), /blog-section/);
const filled = replenishQueue({ queue: [] }, posts, topics, 3);
assert.equal(filled.queue.length, Math.min(3, topics.filter((t) => !posts.some((p) => p.slug === t.slug)).length));
assert.ok(filled.queue.every((item) => item.slug && item.sections));
const unused = topics.find((t) => !posts.some((p) => p.slug === t.slug));
if (unused) {
  const cycle = runCycle({
    keywords: { blogSync: '2.5.0', queue: [briefFromSeed(unused, '2026-10-13')] },
    posts: posts.map((p) => ({ slug: p.slug })),
    topics,
    flushQueue: false,
  });
  assert.equal(cycle.published[0], unused.slug);
}
const exhausted = runCycle({ keywords: { blogSync: '1.0.0', queue: [] }, posts: topics.map((t) => ({ slug: t.slug })), topics, flushQueue: false });
assert.deepEqual(exhausted.published, [], 'an empty pool publishes nothing instead of failing');

const deploy = fs.readFileSync(path.join(root, '.github/workflows/deploy.yml'), 'utf8');
assert.match(deploy, /workflow_run/, 'weekly content commits are deployed');

console.log('audit tests passed');

await import('./seo.test.mjs');
