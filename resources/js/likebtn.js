const likeBtn = document.getElementById('likeBtn');
const btnEmoji = document.getElementById('btnEmoji');
const btnText = document.getElementById('btnText');
const reactions = document.getElementById('reactions');
const options = Array.from(reactions.querySelectorAll(':scope > div'));

let holdTimer = null;
let chosen = null;
let barVisible = false;
let longPress = false;
let currentReaction = "👍🏻";
let activePointerId = null;

const labelsMap = {
    "👍": { text: "Like", color: "text-blue-600", margin: "mb-1" },
    "❤️": { text: "Love", color: "text-red-500", margin: "mb-0" },
    "😆": { text: "Haha", color: "text-yellow-500", margin: "mb-0" },
    "😮": { text: "Wow", color: "text-yellow-500", margin: "mb-0" },
    "😢": { text: "Sad", color: "text-blue-400", margin: "mb-0" },
    "😡": { text: "Angry", color: "text-red-600", margin: "mb-0" },
    "👍🏻": { text: "Like", color: "text-gray-600", margin: "mb-1" }
};

function popButton() {
    likeBtn.classList.add("scale-110");
    setTimeout(() => likeBtn.classList.remove("scale-110"), 150);
}

function updateButton(reaction) {
    const { text, color, margin } = labelsMap[reaction] || { text: "", color: "text-gray-600" };
    btnEmoji.textContent = reaction;
    btnEmoji.className = `${margin}`;
    btnText.textContent = text;
    btnText.className = `font-semibold ${color}`;
    popButton();
}

function showBar() {
    reactions.classList.remove('opacity-0', 'pointer-events-none');
    reactions.classList.add('opacity-100');
    barVisible = true;
    longPress = true;
}

function hideBar() {
    reactions.classList.add('opacity-0', 'pointer-events-none');
    reactions.classList.remove('opacity-100');
    options.forEach(opt => opt.firstElementChild.classList.remove('scale-125'));
    chosen = null;
    barVisible = false;
}

function handleMove(x, y) {
    if (!barVisible) return;
    const el = document.elementFromPoint(x, y);
    const optionDiv = el ? el.closest('#reactions > div') : null;
    if (optionDiv && options.includes(optionDiv)) {
        options.forEach(opt => opt.firstElementChild.classList.remove('scale-125'));
        optionDiv.firstElementChild.classList.add('scale-125');
        chosen = optionDiv.firstElementChild;
    } else {
        options.forEach(opt => opt.firstElementChild.classList.remove('scale-125'));
        chosen = null;
    }
}

likeBtn.addEventListener('pointerdown', (e) => {
    e.preventDefault();
    activePointerId = e.pointerId;
    try { likeBtn.setPointerCapture(activePointerId); } catch (err) { }
    longPress = false;
    clearTimeout(holdTimer);

    // Disable scrolling
    document.body.style.touchAction = 'none';

    // Prevent scrolling explicitly
    document.addEventListener('touchmove', preventScroll, { passive: false });

    holdTimer = setTimeout(() => {
        showBar();
    }, 250);
});

likeBtn.addEventListener('pointermove', (e) => {
    if (activePointerId !== null && e.pointerId === activePointerId) {
        handleMove(e.clientX, e.clientY);
    }
});

document.addEventListener('pointermove', (e) => {
    // Ensure the pointermove event is processed only if it started on the likeBtn
    if (activePointerId !== null && e.pointerId === activePointerId) {
        handleMove(e.clientX, e.clientY);
    }
});

document.addEventListener('pointerup', (e) => {
    if (activePointerId !== null && e.pointerId === activePointerId) {
        clearTimeout(holdTimer);

        if (barVisible) {
            if (chosen) {
                currentReaction = chosen.textContent;
                updateButton(currentReaction);
            }
            hideBar();
        } else if (!longPress) {
            currentReaction = currentReaction === "👍🏻" ? "👍" : "👍🏻";
            updateButton(currentReaction);
        }

        longPress = false;

        // Re-enable scrolling
        document.body.style.touchAction = '';
        document.removeEventListener('touchmove', preventScroll);

        try { likeBtn.releasePointerCapture(activePointerId); } catch (err) { }
        activePointerId = null;
    }
});

document.addEventListener('pointercancel', (e) => {
    if (activePointerId !== null && e.pointerId !== activePointerId) return;
    clearTimeout(holdTimer);
    if (barVisible) hideBar();
    longPress = false;

    // Re-enable scrolling
    document.body.style.touchAction = '';
    document.removeEventListener('touchmove', preventScroll);

    if (activePointerId !== null) {
        try { likeBtn.releasePointerCapture(activePointerId); } catch (err) { }
        activePointerId = null;
    }
});

// Helper function to prevent scrolling
function preventScroll(e) {
    e.preventDefault();
}