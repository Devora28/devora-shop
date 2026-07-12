// === Desktop Search ===

export function desktopSearchFocus() {
    document.getElementById("desktopSearchResult")?.classList.remove("hidden")
    document.getElementById("desktopSearchResultOverlay")?.classList.remove("hidden")
    document.getElementById("desktopSearchInputWrapper")?.classList.add("!bg-muted", "!border-primary")
}

export function desktopSearchUnFocus() {
    document.getElementById("desktopSearchResult")?.classList.add("hidden")
    document.getElementById("desktopSearchResultOverlay")?.classList.add("hidden")
    document.getElementById("desktopSearchInputWrapper")?.classList.remove("!bg-muted", "!border-primary")
}

export function desktopSearchOnType(e) {
    const clearBtn = document.getElementById("desktopSearchClearButton")
    if (e.target.value.length > 0) {
        clearBtn?.classList.add("flex")
        clearBtn?.classList.remove("hidden")
    } else {
        clearBtn?.classList.remove("flex")
        clearBtn?.classList.add("hidden")
    }
}

export function desktopSearchClearValue() {
    const input = document.getElementById("desktopSearchInput")
    const clearBtn = document.getElementById("desktopSearchClearButton")
    if (input) input.value = ""
    clearBtn?.classList.remove("flex")
    clearBtn?.classList.add("hidden")
}

// === Mobile Search ===

export function mobileSearchOnFocus() {
    document.getElementById("headerMobileNavigation")?.classList.add("-translate-y-full")
    document.getElementById("headerMobileTop")?.classList.add("-translate-y-full")
    document.getElementById("headerMobileSearchCloseIcon")?.classList.add("!w-6", "!h-6", "ml-2")
    document.getElementById("headerMobileSearchResult")?.classList.remove("hidden")
    document.documentElement.classList.add("overflow-hidden")
}

export function mobileSearchUnFocus() {
    document.getElementById("headerMobileNavigation")?.classList.remove("-translate-y-full")
    document.getElementById("headerMobileTop")?.classList.remove("-translate-y-full")
    document.getElementById("headerMobileSearchCloseIcon")?.classList.remove("!w-6", "!h-6", "ml-2")
    document.getElementById("headerMobileSearchResult")?.classList.add("hidden")
    document.documentElement.classList.remove("overflow-hidden")
}

export function mobileSearchOnType(e) {
    const clearBtn = document.getElementById("mobileSearchClearButton")
    if (e.target.value.length > 0) {
        clearBtn?.classList.add("flex")
        clearBtn?.classList.remove("hidden")
    } else {
        clearBtn?.classList.remove("flex")
        clearBtn?.classList.add("hidden")
    }
}

export function mobileSearchClearValue() {
    const input = document.getElementById("mobileSearchInput")
    const clearBtn = document.getElementById("mobileSearchClearButton")
    if (input) input.value = ""
    clearBtn?.classList.remove("flex")
    clearBtn?.classList.add("hidden")
}
