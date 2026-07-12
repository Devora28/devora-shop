export function initBorderAnimation() {
    const setMousePosition = (e) => {
        document.querySelectorAll(".border-gradient").forEach((item) => {
            const { left, top } = item.getBoundingClientRect()
            const { clientX, clientY } = e
            item.style.setProperty("--x", `${clientX - left}px`)
            item.style.setProperty("--y", `${clientY - top}px`)
        })
    }

    document.addEventListener("mousemove", setMousePosition)
}

export function initSpecialCountdown() {
    function updateCountdown() {
        const timers = document.querySelectorAll(".product-special-timer")
        const now = new Date().getTime()

        timers.forEach((timer) => {
            const expiryDate = new Date(timer.dataset.expireDate).getTime()
            const distance = expiryDate - now
            const days = Math.floor(distance / (1000 * 60 * 60 * 24))
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))
            const formattedHours = String(hours).padStart(2, "0")
            const formattedMinutes = String(minutes).padStart(2, "0")

            timer.textContent = `${days} : ${formattedHours} : ${formattedMinutes}`;

            if (distance <= 0) {
                timer.remove()
            }
        })
    }

    updateCountdown()
    setInterval(updateCountdown, 1000)
}

export function initProgressBar() {
    function updateProgressBar() {
        const progressBars = document.querySelectorAll(".progress-bar")
        const now = new Date().getTime()

        progressBars.forEach((progressBar) => {
            const startDate = new Date(progressBar.dataset.startDate).getTime()
            const expiryDate = new Date(progressBar.dataset.expireDate).getTime()
            const totalDuration = expiryDate - startDate
            const passedTime = now - startDate
            let progress = (passedTime / totalDuration) * 100

            progress = Math.min(Math.max(progress, 0), 100)
            progressBar.style.width = `${progress}%`;

            if (progress >= 100) {
                const parentContainer = progressBar.parentElement
                if (parentContainer) {
                    parentContainer.parentElement.removeChild(parentContainer)
                }
            }
        })
    }

    updateProgressBar()
    setInterval(updateProgressBar, 1000)
}

export function initCountdownWrappers() {
    const countdownWrappers = document.querySelectorAll(".countdown-wrapper")

    countdownWrappers.forEach((countdownWrapper) => {
        const expireDate = new Date(countdownWrapper.getAttribute("data-expire-date"))

        function updateBigCountdown() {
            const currentDate = new Date()
            const difference = expireDate - currentDate

            const days = Math.floor(difference / (1000 * 60 * 60 * 24))
            const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))
            const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60))
            const seconds = Math.floor((difference % (1000 * 60)) / 1000)

            const secondsElement = countdownWrapper.querySelector("[data-id='seconds']")
            if (secondsElement) secondsElement.textContent = seconds

            const minutesElement = countdownWrapper.querySelector("[data-id='minutes']")
            if (minutesElement) minutesElement.textContent = minutes

            const hoursElement = countdownWrapper.querySelector("[data-id='hours']")
            if (hoursElement) hoursElement.textContent = hours

            const daysElement = countdownWrapper.querySelector("[data-id='days']")
            if (daysElement) daysElement.textContent = days
        }

        updateBigCountdown()
        setInterval(updateBigCountdown, 1000)
    })
}
export function initAccordion() {
    document.querySelectorAll("[data-accordion-item]").forEach((item) => {
        const button = item.querySelector("[data-accordion-button]")
        const content = item.querySelector("[data-accordion-content]")
        const chevron = item.querySelector("[data-accordion-chevron]")
        if (!button || !content) return
        button.addEventListener("click", () => {
            const isOpen = item.classList.contains("open")
            if (isOpen) {
                item.classList.remove("open")
                content.style.maxHeight = null
                chevron?.classList.remove("-rotate-90")
            } else {
                item.classList.add("open")
                content.style.maxHeight = content.scrollHeight + "px"
                chevron?.classList.add("-rotate-90")
            }
        })
        content.addEventListener("transitionend", () => {
            if (!item.classList.contains("open")) {
                content.style.maxHeight = null
            }
        })
    })
}
export function initSearchFilter() {
    document.querySelectorAll("[data-search-item-input-wrapper]").forEach((wrapper) => {
        const input = wrapper.querySelector("input")
        const list = wrapper.nextElementSibling
        if (!input || !list) return

        input.addEventListener("input", () => {
            const term = input.value.trim().toLowerCase()
            list.querySelectorAll("li").forEach((item) => {
                let found = false
                item.querySelectorAll("[data-searchable]").forEach((el) => {
                    if (el.textContent.trim().toLowerCase().includes(term)) found = true
                })
                item.style.display = found ? "block" : "none"
            })
        })
    })
}
export function initCopyToClipboard() {
    document.querySelectorAll("[data-copy-clipboard]").forEach((btn) => {
        btn.addEventListener("click", () => {
            const text = btn.getAttribute("data-copy-clipboard")
            navigator.clipboard.writeText(text).then(() => {
                const copyIcon = btn.querySelector(".i-lucide-copy")
                const checkIcon = btn.querySelector(".i-lucide-check")
                copyIcon?.classList.add("hidden")
                checkIcon?.classList.remove("hidden")
                setTimeout(() => {
                    checkIcon?.classList.add("hidden")
                    copyIcon?.classList.remove("hidden")
                }, 2000)
            })
        })
    })
}
export function initScrollToElement() {
    document.querySelectorAll("[data-scroll-to]").forEach((item) => {
        item.addEventListener("click", () => {
            const target = document.getElementById(item.getAttribute("data-scroll-to"))
            target?.scrollIntoView({ behavior: "smooth" })
        })
    })
}

export function initShowMore() {
    document.querySelectorAll("[data-show-more]").forEach((container) => {
        const content = container.querySelector("[data-show-max]")
        const button = container.querySelector("[data-show-more-button]")
        if (!content || !button) return

        const maxHeight = parseInt(content.getAttribute("data-show-max"), 10)

        function check() {
            content.style.maxHeight = maxHeight + "px"
            if (content.scrollHeight > maxHeight) {
                button.classList.remove("hidden")
            }
        }

        const mediaElements = content.querySelectorAll("img, video")
        if (mediaElements.length === 0) {
            check()
        } else {
            let loaded = 0
            mediaElements.forEach((media) => {
                if (media.complete) {
                    loaded++
                    if (loaded === mediaElements.length) check()
                } else {
                    media.addEventListener("load", () => {
                        loaded++
                        if (loaded === mediaElements.length) check()
                    }, { once: true })
                }
            })
        }
    })
}

// Scroll to Top Button (separate since it needs a ref)
export function setupScrollToTop() {
    const scrollToTopButton = document.getElementById("scrollToTopButton")
    if (scrollToTopButton) {
        scrollToTopButton.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            })
        })
    }
}
export function persianPrice(price){
    if (!price && price !== 0) return '.';
    return new Intl.NumberFormat('fa-IR').format(price);
}
export function calcDiscount(price,discount){
    return price - (price * discount / 100);
}
