// resources/js/app-helpers.js

// ============================================
// ۱۶. Scroll Class Toggle
// ============================================
export function initScrollClass() {
    const elements = document.querySelectorAll('[data-onscrollclass]')
    if (!elements.length) return

    let prevScrollPos = document.documentElement.scrollTop
    let isMegamenuActive = false  // اگه داری، از window بگیر

    window.addEventListener("scroll", () => {
        const currentScrollPos = document.documentElement.scrollTop

        if (currentScrollPos > prevScrollPos && !isMegamenuActive && currentScrollPos > 60) {
            elements.forEach(el => el.classList.add(el.dataset.onscrollclass))
        } else {
            elements.forEach(el => el.classList.remove(el.dataset.onscrollclass))
        }

        prevScrollPos = currentScrollPos
    })
}
