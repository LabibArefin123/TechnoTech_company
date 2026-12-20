export function initializePdfPreview(modal) {
    const pdfViewer = document.getElementById("pdfViewer");
    const pdfPlaceholder = document.getElementById("pdfPlaceholder");

    let objectUrls = [];

    function isPdf(file) {
        return (
            file.type === "application/pdf" ||
            file.name.toLowerCase().endsWith(".pdf")
        );
    }

    function showPdfPreview(file) {
        if (!pdfViewer || !pdfPlaceholder || !isPdf(file)) {
            return;
        }

        const url = URL.createObjectURL(file);

        objectUrls.push(url);

        pdfViewer.src = url;
        pdfViewer.style.display = "block";

        pdfPlaceholder.style.display = "none";
    }

    function resetPdfPreview() {
        if (!pdfViewer || !pdfPlaceholder) {
            return;
        }

        pdfViewer.src = "about:blank";
        pdfViewer.style.display = "none";

        pdfPlaceholder.style.display = "flex";
    }

    function clearObjectUrls() {
        objectUrls.forEach(function (url) {
            URL.revokeObjectURL(url);
        });

        objectUrls = [];
    }

    return {
        isPdf,
        showPdfPreview,
        resetPdfPreview,
        clearObjectUrls,
    };
}
