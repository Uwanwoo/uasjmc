const parameters = new URLSearchParams(window.location.search);
const language = parameters.get("language");
const pageTitle = parameters.get("page");
const sectionIndex = parameters.get("section");
const countryName = parameters.get("country");
const eventTitle = parameters.get("title");
const sectionAnchor = parameters.get("anchor");
const countryElement = document.getElementById("country-name");
const titleElement = document.getElementById("event-title");
const statusElement = document.getElementById("detail-status");
const contentElement = document.getElementById("history-content");
const sourceLink = document.getElementById("source-link");

function getWikipediaPageUrl(title, lang, anchor) {
    const pagePath = title.replace(/ /g, "_").split("/").map(encodeURIComponent).join("/");
    const fragment = anchor ? `#${encodeURIComponent(anchor)}` : "";
    return `https://${lang}.wikipedia.org/wiki/${pagePath}${fragment}`;
}

function extractTextSections(html) {
    const parsedDocument = new DOMParser().parseFromString(html, "text/html");
    const paragraphs = Array.from(parsedDocument.querySelectorAll("p"))
        .map(paragraph => {
            const copy = paragraph.cloneNode(true);
            copy.querySelectorAll("sup, style, script").forEach(node => node.remove());
            return copy.textContent.replace(/\[\d+\]/g, "").replace(/\s+/g, " ").trim();
        })
        .filter(text => text.length > 40);
    if (paragraphs.length) return paragraphs.slice(0, 8);
    return Array.from(parsedDocument.querySelectorAll("li"))
        .map(item => item.textContent.replace(/\[\d+\]/g, "").replace(/\s+/g, " ").trim())
        .filter(text => text.length > 40)
        .slice(0, 8);
}

async function loadHistoryDetail() {
    countryElement.textContent = countryName || "Negara atau wilayah";
    titleElement.textContent = eventTitle || "Detail sejarah";

    if (!["id", "en"].includes(language) || !pageTitle || !/^\d+(?:\.\d+)*$/.test(sectionIndex || "")) {
        statusElement.textContent = "Tautan detail sejarah tidak valid. Kembali ke peta dan pilih peristiwa lagi.";
        return;
    }

    sourceLink.href = getWikipediaPageUrl(pageTitle, language, sectionAnchor);
    sourceLink.hidden = false;

    try {
        const apiUrl = new URL(`https://${language}.wikipedia.org/w/api.php`);
        Object.entries({
            action: "parse",
            page: pageTitle,
            section: sectionIndex,
            prop: "text",
            format: "json",
            formatversion: "2",
            origin: "*"
        }).forEach(([key, value]) => apiUrl.searchParams.set(key, value));

        const response = await fetch(apiUrl);
        if (!response.ok) throw new Error(`Wikipedia merespons dengan status ${response.status}.`);
        const data = await response.json();
        if (data.error) throw new Error(data.error.info || "Bagian sejarah tidak ditemukan.");

        const paragraphs = extractTextSections(data.parse.text);
        if (!paragraphs.length) throw new Error("Bagian sejarah ini belum memiliki uraian teks.");

        const content = document.createDocumentFragment();
        paragraphs.forEach(text => {
            const paragraph = document.createElement("p");
            paragraph.textContent = text;
            content.appendChild(paragraph);
        });
        contentElement.appendChild(content);
        statusElement.textContent = "";
    } catch (error) {
        statusElement.textContent = `Uraian sejarah gagal dimuat: ${error.message}`;
    }
}

loadHistoryDetail();
