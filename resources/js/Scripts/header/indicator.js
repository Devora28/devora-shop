export function initDesktopNavbarIndicator() {
    const indicator = document.getElementById("desktopNavbarIndicator")
    const navItems = document.querySelectorAll(".desktop-nav-item")
    if (!indicator || !navItems.length) return

    navItems.forEach(item => {
        item.addEventListener("mouseenter", (e) => {
            const offsetLeft = e.currentTarget.offsetLeft
            const offsetWidth = e.currentTarget.offsetWidth
            indicator.style.transform = `translate3d(${offsetLeft}px, 0, 0)`
            indicator.style.width = `${offsetWidth}px`
            const color = e.currentTarget.dataset.color
            if (color) indicator.style.backgroundColor = color
        })

        item.addEventListener("mouseleave", () => {
            indicator.style.width = 0
            indicator.style.backgroundColor = ""
        })
    })

    // Initialize position
    const firstItem = navItems[0]
    if (firstItem) {
        indicator.style.transform = `translate3d(${firstItem.offsetLeft}px, 0, 0)`
    }
}
