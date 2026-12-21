// The homepage template provides the carousel, suggestion banner and finder.
const page = document.querySelector('.dolopi');
const slides = page.querySelectorAll('.dots button');
const photo = page.querySelector('.slides img');
// Expose a single pressed button to assistive technology and the active-state CSS.
function select(buttons, selected) {
    buttons.forEach(button => button.setAttribute('aria-pressed', button === selected));
}
// Update the displayed photo and its description together.
slides.forEach(button => button.onclick = () => {
    photo.src = button.dataset.src;
    photo.alt = button.getAttribute('aria-label');
    select(slides, button);
});

// Sample dishes grouped by the category keys in front-page.php.
const dishes = {
    steak: ['کباب تابه‌ای مرغ', 'زرشک پلو با مرغ'],
    salad: ['سالاد شیرازی', 'سالاد فصل'],
    pizza: ['پیتزا', 'همبرگر'],
    fish: ['ماهی کبابی', 'میگو پلو'],
    sweets: ['کیک فنجانی', 'شیر برنج'],
    pan: ['نیمرو', 'املت گوجه فرنگی']
};
// Searchable ingredient terms supplement the visible dish names.
const ingredientsByDish = {
    'کباب تابه‌ای مرغ': 'مرغ پیاز گوجه', 'زرشک پلو با مرغ': 'مرغ برنج زرشک',
    'سالاد شیرازی': 'خیار گوجه پیاز', 'سالاد فصل': 'کاهو هویج',
    'پیتزا': 'پنیر قارچ', 'همبرگر': 'گوشت نان', 'ماهی کبابی': 'ماهی لیمو',
    'میگو پلو': 'میگو برنج', 'کیک فنجانی': 'آرد تخم مرغ', 'شیر برنج': 'شیر برنج',
    'نیمرو': 'تخم مرغ', 'املت گوجه فرنگی': 'تخم مرغ گوجه فرنگی', 'سوپ شیر': 'شیر جو'
};
// The finder remains available when the category buttons are hidden.
const finder = page.querySelector('#finder');
const [category, meal] = finder.querySelectorAll('select');
const ingredients = finder.querySelector('#ingredients');
// Keep ingredient shortcuts in sync with the editable comma-separated list.
const shortcuts = finder.querySelectorAll('.ingredient-options button');
function selectedIngredients() {
    return ingredients.value.split(/[،,]/).map(value => value.trim()).filter(Boolean);
}
ingredients.addEventListener('input', () => {
    const values = selectedIngredients();
    shortcuts.forEach(button => button.setAttribute('aria-pressed', values.includes(button.textContent)));
});
shortcuts.forEach(button => button.addEventListener('click', () => {
    const values = new Set(selectedIngredients());
    if (!values.delete(button.textContent)) values.add(button.textContent);
    ingredients.value = [...values].join('، ');
    ingredients.dispatchEvent(new Event('input'));
}));
const categories = page.querySelectorAll('[data-category]');
const suggestion = page.querySelector('.suggest');
let index = 0;
// Synchronize category state, dish name and the corresponding photo or icon.
function suggest() {
    const key = category.value;
    select(categories, page.querySelector('[data-category="' + key + '"]'));
    suggestion.querySelector('strong').textContent = dishes[key][index];
    const icon = suggestion.querySelector('img');
    icon.src = key === 'steak' && !index ? photo.src.replace(/[^/]+$/, 'kebab.webp') :
        photo.src.replace(/[^/]+$/, key + '.webp');
    icon.style.objectFit = key === 'steak' && !index ? 'cover' : 'contain';
}
// Selecting a category always starts at its first suggestion.
categories.forEach(button => button.onclick = () => {
    category.value = button.dataset.category;
    index = 0;
    suggest();
});
// Each sample category contains two dishes.
page.querySelector('#next').onclick = () => {
    index = 1 - index;
    suggest();
};
const output = page.querySelector('output');
// Match any comma-separated word against names and ingredients, then announce plain text.
function search(items, query) {
    const words = query.trim().split(/[،,\s]+/).filter(Boolean);
    output.textContent = items.filter(item => words.some(word => (item + ' ' + (ingredientsByDish[item] || '')).includes(word)) || !words.length).join('، ') || 'نتیجه‌ای پیدا نشد.';
    output.scrollIntoView({block:'center'});
}
// Restrict breakfast suggestions before applying the ingredient search.
finder.onsubmit = event => {
    event.preventDefault();
    const breakfast = ['نیمرو', 'املت گوجه فرنگی', 'شیر برنج', 'کیک فنجانی'];
    search(dishes[category.value].filter(item => meal.value !== 'صبحانه' || breakfast.includes(item)), ingredients.value);
};
// On the homepage, include food blog titles alongside dishes in header results.
page.querySelector('.bar form').onsubmit = event => {
    event.preventDefault();
    search([...Object.values(dishes).flat(), 'سوپ شیر', ...Array.from(page.querySelectorAll('.posts h3'), h => h.textContent)], event.target.elements[0].value);
};
