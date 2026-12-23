// Builds the /start questionnaire markup from questionnaire.cjs.
// Run from the project folder: node resources/questionnaire/build.cjs
// Writes two Blade partials that pages/start.blade.php includes:
//   resources/views/partials/questionnaire/indicator.blade.php  (step pills)
//   resources/views/partials/questionnaire/steps.blade.php      (one fieldset per step)

const fs = require('fs');
const path = require('path');
const steps = require('./questionnaire.cjs');

const outDir = path.join(__dirname, '..', 'views', 'partials', 'questionnaire');

// Names a form control must not use, because form.<name> would return the control.
const reserved = ['action', 'method', 'target', 'style', 'role', 'submit', 'reset', 'length', 'elements', 'id', 'title', 'encoding', 'enctype', 'acceptCharset', 'autocomplete', 'noValidate', 'className', 'dataset', 'hidden'];
steps.forEach((s) => s.fields.forEach((f) => {
  if (reserved.includes(f.name)) throw new Error('Field name "' + f.name + '" clashes with a form property. Rename it.');
}));

const swatches = {
  'Dark and luxurious': 'lux',
  'Light and minimal': 'min',
  'Bold and colorful': 'bold',
  'Warm and friendly': 'warm',
  'Classic and elegant': 'classic',
  'Not sure, surprise me': 'any'
};

const errors = {
  name: 'Enter your full name.',
  email: 'Enter an email address like name@business.com.',
  whatsapp: 'Enter your phone or WhatsApp number with the country code.',
  country: 'Enter the country you’re based in.',
  business: 'Enter your business name.',
  industry: 'Choose your industry, or pick Other.',
  about: 'Tell us what your business does.',
  areas: 'Tell us where your customers are.',
  usp: 'Tell us why customers choose you.',
  services: 'List at least one product or service.',
  customers: 'Describe your ideal customer.',
  problems: 'Tell us what brings customers to you.',
  admire: 'Add at least one website you like, and why.',
  goals: 'Pick at least one goal.',
  main_action: 'Choose the one action that matters most.',
  type: 'Choose a type of website.'
};

// HTML-escape, and keep Blade from reading "@word" or "{{" in the copy.
function esc(value) {
  return String(value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/@/g, '&#64;')
    .replace(/\{/g, '&#123;')
    .replace(/\}/g, '&#125;');
}

function errorFor(field) {
  if (field.error) return field.error;
  if (errors[field.name]) return errors[field.name];
  if (field.type === 'chips') return 'Pick at least one option.';
  if (['radio', 'cards', 'styles', 'select'].includes(field.type)) return 'Choose one option.';
  return 'Please answer this question.';
}

function tag(field) {
  return field.required ? ' <span class="field__req">Required</span>' : '';
}

function helpLines(field, id) {
  const lines = [];
  if (field.help) lines.push(`<p class="field__help" id="${id}-help">${esc(field.help)}</p>`);
  if (field.required) lines.push(`<p class="field__error" id="${id}-error" hidden></p>`);
  return lines;
}

function textField(field, id) {
  const attrs = [`id="${id}"`, `name="${field.name}"`];
  const label = esc(field.label);
  if (field.type === 'textarea') {
    attrs.push(`rows="${field.rows || 3}"`);
  } else {
    attrs.push(`type="${field.type}"`);
    if (field.autocomplete) attrs.push(`autocomplete="${field.autocomplete}"`);
    if (field.type === 'email') attrs.push('inputmode="email"', 'spellcheck="false"', 'autocapitalize="off"');
    if (field.type === 'tel') attrs.push('inputmode="tel"');
    if (field.type === 'url') attrs.push('inputmode="url"', 'spellcheck="false"', 'autocapitalize="off"');
    if (field.type === 'number') {
      attrs.push('inputmode="numeric"', 'step="1"');
      if (field.min != null) attrs.push(`min="${field.min}"`);
      if (field.max != null) attrs.push(`max="${field.max}"`);
    }
  }
  if (field.placeholder) attrs.push(`placeholder="${esc(field.placeholder)}"`);
  if (field.required) attrs.push('required', `data-error="${esc(errorFor(field))}"`);
  if (field.help) attrs.push(`aria-describedby="${id}-help"`);
  attrs.push(`data-label="${label}"`);
  const control = field.type === 'textarea' ? `<textarea ${attrs.join(' ')}></textarea>` : `<input ${attrs.join(' ')}>`;
  return [`<label for="${id}">${label}${tag(field)}</label>`, control, ...helpLines(field, id)];
}

function selectField(field, id) {
  const label = esc(field.label);
  const attrs = [`id="${id}"`, `name="${field.name}"`];
  if (field.required) attrs.push('required', `data-error="${esc(errorFor(field))}"`);
  if (field.help) attrs.push(`aria-describedby="${id}-help"`);
  attrs.push(`data-label="${label}"`);
  const options = ['<option value="">Choose one</option>', ...field.options.map((o) => `<option>${esc(o)}</option>`)];
  return [`<label for="${id}">${label}${tag(field)}</label>`, `<select ${attrs.join(' ')}>`, ...options.map((o) => '  ' + o), '</select>', ...helpLines(field, id)];
}

function groupField(field, id) {
  const label = esc(field.label);
  const isChips = field.type === 'chips';
  const kind = { radio: 'inline', cards: 'cards', styles: 'styles', chips: 'chips' }[field.type];
  const groupAttrs = [`class="options options--${kind}"`, `role="${isChips ? 'group' : 'radiogroup'}"`, `aria-labelledby="${id}-label"`];
  if (field.required) groupAttrs.push(`data-required-group="${field.name}"`, `data-error="${esc(errorFor(field))}"`, 'aria-required="true"');
  if (field.max) groupAttrs.push(`data-max="${field.max}"`);
  if (field.help) groupAttrs.push(`aria-describedby="${id}-help"`);
  const inputType = isChips ? 'checkbox' : 'radio';
  const checked = field.checked || [];
  const items = field.options.map((option) => {
    const value = Array.isArray(option) ? option[0] : option;
    const on = checked.includes(value) ? ' checked' : '';
    const input = `<input type="${inputType}" name="${field.name}" value="${esc(value)}" data-label="${label}"${on}>`;
    if (field.type === 'cards') {
      return `<label class="opt opt--card">${input}<span class="opt__box"><svg class="ic" aria-hidden="true"><use href="#${option[2]}"/></svg><strong>${esc(value)}</strong><small>${esc(option[1])}</small></span></label>`;
    }
    if (field.type === 'styles') {
      return `<label class="opt opt--style">${input}<span class="opt__box"><i class="swatch swatch--${swatches[value] || 'any'}" aria-hidden="true"></i>${esc(value)}</span></label>`;
    }
    return `<label class="opt${isChips ? ' opt--chip' : ''}">${input}<span class="opt__box">${esc(value)}</span></label>`;
  });
  const hint = isChips && !field.max ? ' <span class="field__opt">Pick all that apply</span>' : '';
  return [
    `<span class="field__label" id="${id}-label">${label}${tag(field)}${hint}</span>`,
    `<div ${groupAttrs.join(' ')}>`,
    ...items.map((i) => '  ' + i),
    '</div>',
    ...helpLines(field, id)
  ];
}

function fieldBlock(field) {
  const id = 'b-' + field.name;
  let inner;
  if (['radio', 'cards', 'styles', 'chips'].includes(field.type)) inner = groupField(field, id);
  else if (field.type === 'select') inner = selectField(field, id);
  else inner = textField(field, id);
  const open = field.show ? `<div class="field" data-show-when="${esc(field.show)}" hidden>` : '<div class="field">';
  return [open, ...inner.map((l) => '  ' + l), '</div>'];
}

function stepBlock(step, k) {
  const lines = [];
  const first = k === 0;
  lines.push(`<fieldset class="brief__step${first ? ' is-active' : ''}" data-step="${k}" data-step-name="${esc(step.name)}"${first ? '' : ' hidden'}>`);
  lines.push(`  <legend class="brief__legend">${esc(step.name)}</legend>`);
  if (step.intro) lines.push(`  <p class="brief__intro">${esc(step.intro)}</p>`);
  const fields = step.fields;
  for (let i = 0; i < fields.length; i++) {
    const f = fields[i];
    const g = fields[i + 1];
    if (f.half && !f.show && g && g.half && !g.show) {
      lines.push('  <div class="field-row">');
      fieldBlock(f).forEach((l) => lines.push('    ' + l));
      fieldBlock(g).forEach((l) => lines.push('    ' + l));
      lines.push('  </div>');
      i++;
    } else {
      fieldBlock(f).forEach((l) => lines.push('  ' + l));
    }
  }
  lines.push('</fieldset>');
  return lines.join('\n');
}

const banner = '{{-- Generated by resources/questionnaire/build.cjs from questionnaire.cjs. Edit the spec, then run: node resources/questionnaire/build.cjs --}}';

const indicator = [
  banner,
  '<ol class="brief__steps" aria-hidden="true">',
  ...steps.map((s, k) => `  <li${k === 0 ? ' class="is-current"' : ''}><span class="brief__num">${k + 1}</span><span class="brief__name">${esc(s.short || s.name)}</span></li>`),
  '</ol>',
  `<p class="brief__status" aria-live="polite" data-brief-status>Step 1 of ${steps.length}: ${esc(steps[0].name)}</p>`
].join('\n') + '\n';

const body = [banner, ...steps.map(stepBlock)].join('\n\n') + '\n';

fs.mkdirSync(outDir, { recursive: true });
fs.writeFileSync(path.join(outDir, 'indicator.blade.php'), indicator);
fs.writeFileSync(path.join(outDir, 'steps.blade.php'), body);

const total = steps.reduce((n, s) => n + s.fields.length, 0);
const required = steps.reduce((n, s) => n + s.fields.filter((f) => f.required).length, 0);
console.log(`${steps.length} steps, ${total} questions (${required} required) written to ${path.relative(process.cwd(), outDir)}`);
