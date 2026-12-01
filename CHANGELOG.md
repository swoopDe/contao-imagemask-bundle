## [2.0.0]

### Added

- Contao 6.x support (`contao/core-bundle: ^4.13 || ^5.0 || ^6.0`).
  Tested with Contao 6.0 and RockSolid Custom Elements 2.5.
- Bundled brushes: 40 masks in 768, 1024 and 1280 px
  (WebP with transparency), stored as `{size}/{color}/{name}-{color}-{size}.webp`.
- New backend picker (`imagemaskBrushPicker`), collapsed by default: the header
  "Select bundled brush" shows the current selection and updates immediately
  (`brush-picker.js`); clicking it opens one preview tile per brush,
  grouped by color, with a size and mode select below each tile. Order and names (DE/EN)
  can be set in `brushes.json`; `"newRow": true` starts a new row of tiles.
- Brush mode "normal" or "inverted", selectable below each brush tile.
  Inverted: the image is visible everywhere and the brush shape is cut out
  (`mask-composite: exclude`). Stored as `{path}|invert`.
- A custom mask SVG takes precedence over the selected brush.
  At least one of them is required.
- Composer keywords (English and German) for better discoverability
  on Packagist and in the Contao extension list.

### Changed

- Changed license from MIT to Swoop Attribution License 1.0.
- Free use for private and commercial projects remains permitted.
- Attribution and a link to the official project page are required
  for publicly accessible websites.
- Added ATTRIBUTION.md.
- Field "Mask SVG" is now optional, accepts SVG, PNG and WebP and is labeled
  "Custom mask (SVG, PNG, WebP)". The stored field name `maskSvg` is unchanged.
- Updated Composer package metadata.
- Backend: image and mask SVG pickers are now displayed side by side
  (50% width each).
- Backend: "Image scaling" and "Image position" select boxes are now
  displayed side by side (50% width each).
- README: documented Contao 6 support and the new license.
- LICENSE.md: designated the official project page as the required
  link target and clarified that third-party dependencies keep their
  own licenses.

### Licensing

All versions prior to 2.0.0 remain licensed under MIT.
