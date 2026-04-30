const appShell = document.querySelector("[data-lesson-count]");
const lessonTabs = [...document.querySelectorAll("[data-lesson-target]")];
const lessonPanels = [...document.querySelectorAll("[data-lesson]")];
const doneButtons = [...document.querySelectorAll("[data-mark]")];
const progressText = document.querySelector("#progressText");
const progressFill = document.querySelector("#progressFill");
const storageKey = "phpLogicProgress";
const lessonCount = Number(appShell?.dataset.lessonCount || 0);

const normalize = (value) => value.trim().replace(/\s+/g, " ").toLowerCase();

const readProgress = () => {
    try {
        return JSON.parse(localStorage.getItem(storageKey)) || [];
    } catch (error) {
        return [];
    }
};

const saveProgress = (items) => {
    localStorage.setItem(storageKey, JSON.stringify([...new Set(items)]));
    renderProgress();
};

const renderProgress = () => {
    const done = readProgress();
    const percent = lessonCount === 0 ? 0 : Math.round((done.length / lessonCount) * 100);

    if (progressText) {
        progressText.textContent = `${done.length} de ${lessonCount}`;
    }

    if (progressFill) {
        progressFill.style.width = `${percent}%`;
    }

    lessonTabs.forEach((tab) => {
        tab.classList.toggle("is-done", done.includes(tab.dataset.lessonTarget));
    });
};

const activateLesson = (lessonId) => {
    lessonTabs.forEach((tab) => {
        tab.classList.toggle("is-active", tab.dataset.lessonTarget === lessonId);
    });

    lessonPanels.forEach((panel) => {
        panel.classList.toggle("is-active", panel.dataset.lesson === lessonId);
    });
};

lessonTabs.forEach((tab) => {
    tab.addEventListener("click", () => activateLesson(tab.dataset.lessonTarget));
});

doneButtons.forEach((button) => {
    button.addEventListener("click", () => {
        const done = readProgress();
        saveProgress([...done, button.dataset.mark]);
    });
});

document.querySelectorAll(".quiz-card").forEach((card) => {
    const input = card.querySelector("input");
    const feedback = card.querySelector(".feedback");
    const button = card.querySelector(".check-answer");

    button.addEventListener("click", () => {
        const expected = normalize(card.dataset.answer);
        const current = normalize(input.value);

        if (current === expected) {
            feedback.textContent = "Correcto. Esa es la salida.";
            feedback.className = "feedback ok";
            saveProgress([...readProgress(), card.dataset.quiz]);
            return;
        }

        feedback.textContent = "Revisa el orden de ejecucion y prueba otra vez.";
        feedback.className = "feedback error";
    });

    input.addEventListener("keydown", (event) => {
        if (event.key === "Enter") {
            button.click();
        }
    });
});

const runTrainer = () => {
    const age = Number(document.querySelector("#ageInput")?.value || 0);
    const table = Number(document.querySelector("#tableInput")?.value || 1);
    const limit = Number(document.querySelector("#limitInput")?.value || 1);
    const output = [];

    output.push(age >= 18 ? "if: Puede entrar" : "if: Debe esperar");
    output.push("");
    output.push(`for: Tabla del ${table}`);

    for (let i = 1; i <= limit; i++) {
        output.push(`${table} x ${i} = ${table * i}`);
    }

    const consoleOutput = document.querySelector("#consoleOutput");

    if (consoleOutput) {
        consoleOutput.textContent = output.join("\n");
    }
};

document.querySelector("#runTrainer")?.addEventListener("click", runTrainer);

renderProgress();
runTrainer();
