const fs = require('fs');
const path = require('path');

const tailwindConfigPath = path.join(__dirname, 'tailwind.config.js');
const appCssPath = path.join(__dirname, 'resources', 'css', 'app.css');

let configContent = fs.readFileSync(tailwindConfigPath, 'utf8');

const lightColors = {
    'primary':                    '#994700',
    'primary-container':          '#ff7a00',
    'primary-fixed':              '#ffdbc8',
    'primary-fixed-dim':          '#ffb68b',
    'on-primary':                 '#ffffff',
    'on-primary-container':       '#5c2800',
    'on-primary-fixed':           '#321200',
    'on-primary-fixed-variant':   '#753400',
    'secondary':                  '#635e54',
    'secondary-container':        '#e7dfd2',
    'secondary-fixed':            '#eae1d5',
    'secondary-fixed-dim':        '#cdc5b9',
    'on-secondary':               '#ffffff',
    'on-secondary-container':     '#676258',
    'on-secondary-fixed':         '#1f1b14',
    'on-secondary-fixed-variant': '#4b463d',
    'tertiary':                   '#555f6f',
    'tertiary-container':         '#97a1b3',
    'tertiary-fixed':             '#d9e3f6',
    'tertiary-fixed-dim':         '#bdc7d9',
    'on-tertiary':                '#ffffff',
    'on-tertiary-container':      '#2e3846',
    'on-tertiary-fixed':          '#121c2a',
    'on-tertiary-fixed-variant':  '#3d4756',
    'surface':                    '#f8f9fb',
    'surface-dim':                '#d9dadc',
    'surface-bright':             '#f8f9fb',
    'surface-tint':               '#994700',
    'surface-variant':            '#e1e2e4',
    'surface-container':          '#edeef0',
    'surface-container-high':     '#e7e8ea',
    'surface-container-highest':  '#e1e2e4',
    'surface-container-low':      '#f3f4f6',
    'surface-container-lowest':   '#ffffff',
    'on-surface':                 '#191c1e',
    'on-surface-variant':         '#584235',
    'outline':                    '#8c7263',
    'outline-variant':            '#e0c0af',
    'background':                 '#f8f9fb',
    'on-background':              '#191c1e',
    'inverse-surface':            '#2e3132',
    'inverse-primary':            '#ffb68b',
    'inverse-on-surface':         '#f0f1f3',
    'error':                      '#ba1a1a',
    'error-container':            '#ffdad6',
    'on-error':                   '#ffffff',
    'on-error-container':         '#93000a',
};

const darkColors = {
    'primary':                    '#ffb68b',
    'primary-container':          '#753400',
    'primary-fixed':              '#ffdbc8',
    'primary-fixed-dim':          '#ffb68b',
    'on-primary':                 '#5c2800',
    'on-primary-container':       '#ffdbc8',
    'on-primary-fixed':           '#321200',
    'on-primary-fixed-variant':   '#753400',
    'secondary':                  '#cdc5b9',
    'secondary-container':        '#4b463d',
    'secondary-fixed':            '#eae1d5',
    'secondary-fixed-dim':        '#cdc5b9',
    'on-secondary':               '#343027',
    'on-secondary-container':     '#eae1d5',
    'on-secondary-fixed':         '#1f1b14',
    'on-secondary-fixed-variant': '#4b463d',
    'tertiary':                   '#bdc7d9',
    'tertiary-container':         '#3d4756',
    'tertiary-fixed':             '#d9e3f6',
    'tertiary-fixed-dim':         '#bdc7d9',
    'on-tertiary':                '#262f3f',
    'on-tertiary-container':      '#d9e3f6',
    'on-tertiary-fixed':          '#121c2a',
    'on-tertiary-fixed-variant':  '#3d4756',
    'surface':                    '#161615',
    'surface-dim':                '#161615',
    'surface-bright':             '#3e3e3a',
    'surface-tint':               '#ffb68b',
    'surface-variant':            '#3e3e3a',
    'surface-container':          '#1c1c1a',
    'surface-container-high':     '#2e2e2b',
    'surface-container-highest':  '#3e3e3a',
    'surface-container-low':      '#161615',
    'surface-container-lowest':   '#0a0a0a',
    'on-surface':                 '#ededec',
    'on-surface-variant':         '#a1a09a',
    'outline':                    '#62605b',
    'outline-variant':            '#3e3e3a',
    'background':                 '#0a0a0a',
    'on-background':              '#ededec',
    'inverse-surface':            '#f8f9fb',
    'inverse-primary':            '#994700',
    'inverse-on-surface':         '#191c1e',
    'error':                      '#ffb4ab',
    'error-container':            '#93000a',
    'on-error':                   '#690005',
    'on-error-container':         '#ffdad6',
};

// Replace hex codes with var(--color-name) in tailwind.config.js
for (const key of Object.keys(lightColors)) {
    const regex = new RegExp(`'${key}':\\s*'[#a-zA-Z0-9]+'`, 'g');
    configContent = configContent.replace(regex, `'${key}': 'var(--color-${key})'`);
}
fs.writeFileSync(tailwindConfigPath, configContent);

// Append variables to app.css
let cssRoot = ":root {\n";
for (const [key, value] of Object.entries(lightColors)) {
    cssRoot += `  --color-${key}: ${value};\n`;
}
cssRoot += "}\n";

let cssDark = ".dark {\n";
for (const [key, value] of Object.entries(darkColors)) {
    cssDark += `  --color-${key}: ${value};\n`;
}
cssDark += "}\n";

let appCssContent = fs.readFileSync(appCssPath, 'utf8');

// Also update body background to use variables
appCssContent = appCssContent.replace(
    /background-color: #f8f9fb;/g,
    'background-color: var(--color-background);'
);
appCssContent = appCssContent.replace(
    /color: #191c1e;/g,
    'color: var(--color-on-background);'
);

appCssContent = `${cssRoot}\n${cssDark}\n${appCssContent}`;

fs.writeFileSync(appCssPath, appCssContent);

console.log("Successfully patched colors to CSS variables!");
