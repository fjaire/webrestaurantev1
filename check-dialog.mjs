const files = ['dialog-base.js', 'dialog.js', 'drawer.js'];
for (const f of files) {
  const t = await (await fetch(`https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/js/dist/${f}`)).text();
  const m = [...t.matchAll(/data-bs-toggle=\\?"([a-z]+)\\?"/g)].map(x => x[1]);
  const m2 = [...t.matchAll(/SELECTOR_DATA_TOGGLE=('[^']+')/g)].map(x => x[1]);
  console.log(f, {toggles: [...new Set(m)], selectors: [...new Set(m2)]});
}
