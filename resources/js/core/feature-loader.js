const jsModules = import.meta.glob('../features/*.js');
const cssModules = import.meta.glob('../../css/features/*.css');

export async function bootFeatureExtension() {
    const key = document.querySelector('[data-intermediate-lab]')?.dataset.intermediateLab;
    if (!key) return;

    const jsPath = `../features/${key}.js`;
    const cssPath = `../../css/features/${key}.css`;

    if (cssModules[cssPath]) await cssModules[cssPath]();
    if (jsModules[jsPath]) {
        const module = await jsModules[jsPath]();
        if (typeof module.boot === 'function') module.boot();
    }
}
