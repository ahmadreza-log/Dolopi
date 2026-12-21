const fs = require('node:fs');
const { compile } = require('tailwindcss');
const { Scanner } = require('@tailwindcss/oxide');

// Scan theme PHP and JavaScript for utilities without applying Tailwind Preflight.
async function build() {
    const scanner = new Scanner({ sources: [{ base: __dirname, pattern: '**/*.{php,js}', negated: false }] });
    const theme = fs.readFileSync(require.resolve('tailwindcss/theme.css'), 'utf8');
    const compiler = await compile(theme + '\n@tailwind utilities;');
    const css = compiler.build(scanner.scan());
// Fail before replacing the compiled stylesheet if the layout classes are missing.
    if (!css.includes('.container {') || !css.includes('.mx-auto {')) throw Error('Missing layout utilities');
    fs.writeFileSync('assets/tailwind.css', '/* Generated utilities. Edit template classes and run npm run build. */\n' + css);
}

build();
