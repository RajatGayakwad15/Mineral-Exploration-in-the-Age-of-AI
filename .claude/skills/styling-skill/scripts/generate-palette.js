#!/usr/bin/env node

/**
 * Palette Generator
 *
 * Generates 100–900 shade scales from a base hex color.
 * The input color is treated as the 500 (mid) shade.
 *
 * Usage:
 *   node generate-palette.js --name apple --hex "#279251"
 *   node generate-palette.js --name grape --hex "#a961bc" --name lime --hex "#80BF23"
 *   node generate-palette.js --config palette.json
 *
 * Config JSON format:
 *   { "colors": [{ "name": "apple", "hex": "#279251" }, { "name": "grape", "hex": "#a961bc" }] }
 *
 * Output: CSS custom properties ready to paste into your @theme block.
 */

// --- Color math utilities ---

function hexToRgb(hex) {
  const clean = hex.replace("#", "");
  return {
    r: parseInt(clean.substring(0, 2), 16),
    g: parseInt(clean.substring(2, 4), 16),
    b: parseInt(clean.substring(4, 6), 16),
  };
}

function rgbToHex({ r, g, b }) {
  const toHex = (n) =>
    Math.round(Math.min(255, Math.max(0, n)))
      .toString(16)
      .padStart(2, "0");
  return `#${toHex(r)}${toHex(g)}${toHex(b)}`;
}

function mixColors(color1, color2, weight) {
  // weight: 0 = all color1, 1 = all color2
  return {
    r: color1.r + (color2.r - color1.r) * weight,
    g: color1.g + (color2.g - color1.g) * weight,
    b: color1.b + (color2.b - color1.b) * weight,
  };
}

/**
 * Generate a 100–900 shade scale from a base hex color.
 * The base is placed at 500. Lighter shades mix toward white,
 * darker shades mix toward black.
 *
 * Shade distribution tuned to match Tailwind's default palette feel:
 *   100 = very light tint, 900 = very dark shade
 */
function generateShades(hex) {
  const base = hexToRgb(hex);
  const white = { r: 255, g: 255, b: 255 };
  const black = { r: 0, g: 0, b: 0 };

  // Mix ratios — how much white (for light) or black (for dark) to blend
  const lightMix = {
    100: 0.88, // 88% white
    200: 0.75, // 75% white
    300: 0.55, // 55% white
    400: 0.3,  // 30% white
  };

  const darkMix = {
    600: 0.15, // 15% black
    700: 0.32, // 32% black
    800: 0.5,  // 50% black
    900: 0.68, // 68% black
  };

  const shades = {};

  for (const [shade, ratio] of Object.entries(lightMix)) {
    shades[shade] = rgbToHex(mixColors(base, white, ratio));
  }

  shades[500] = hex.startsWith("#") ? hex : `#${hex}`;

  for (const [shade, ratio] of Object.entries(darkMix)) {
    shades[shade] = rgbToHex(mixColors(base, black, ratio));
  }

  return shades;
}

// --- CLI argument parsing ---

function parseArgs(args) {
  const colors = [];
  let i = 0;

  while (i < args.length) {
    if (args[i] === "--config") {
      const fs = require("fs");
      const config = JSON.parse(fs.readFileSync(args[i + 1], "utf-8"));
      return config.colors;
    }

    if (args[i] === "--name") {
      const name = args[i + 1];
      if (args[i + 2] === "--hex") {
        colors.push({ name, hex: args[i + 3] });
        i += 4;
      } else {
        console.error(`Expected --hex after --name ${name}`);
        process.exit(1);
      }
    } else {
      i++;
    }
  }

  return colors;
}

// --- Fixed palette colors ---

const FIXED_COLORS = `  /* === FIXED COLORS === */
  --color-white: #ffffff;
  --color-beige: #F9F6F1;
  --color-black: #000000;
  --color-ink: #101010;
  --color-muted: #555555;`;

// --- Main ---

function main() {
  const args = process.argv.slice(2);

  if (args.length === 0 || args.includes("--help")) {
    console.log(`
Palette Generator — generates 100-900 shade scales for Tailwind CSS 4

Usage:
  node generate-palette.js --name apple --hex "#279251"
  node generate-palette.js --name grape --hex "#a961bc" --name lime --hex "#80BF23"
  node generate-palette.js --config palette.json

Config JSON format:
  { "colors": [{ "name": "apple", "hex": "#279251" }, { "name": "grape", "hex": "#a961bc" }] }

The input hex is treated as the 500 shade. Lighter (100-400) and darker (600-900)
shades are generated automatically.

Output is CSS custom properties for your @theme block.
    `);
    process.exit(0);
  }

  const colors = parseArgs(args);

  if (colors.length === 0) {
    console.error("No colors provided. Use --name <name> --hex <hex> or --config <file>");
    process.exit(1);
  }

  console.log("/* Paste this into your @theme block in global.css */\n");
  console.log(FIXED_COLORS);
  console.log("");

  for (const { name, hex } of colors) {
    const shades = generateShades(hex);
    console.log(`  /* ${name} — base: ${hex} */`);
    for (const shade of [100, 200, 300, 400, 500, 600, 700, 800, 900]) {
      console.log(`  --color-${name}-${shade}: ${shades[shade]};`);
    }
    console.log("");
  }
}

main();
