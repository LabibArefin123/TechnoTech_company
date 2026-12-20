export function formatFileSize(bytes) {
    if (bytes < 1024) {
        return bytes + " B";
    }

    if (bytes < 1024 * 1024) {
        return (bytes / 1024).toFixed(1) + " KB";
    }

    return (bytes / (1024 * 1024)).toFixed(2) + " MB";
}

export function getFileIcon(file) {
    if (file.type.startsWith("image/")) {
        return "image";
    }

    if (
        file.type === "application/pdf" ||
        file.name.toLowerCase().endsWith(".pdf")
    ) {
        return "file-pdf";
    }

    return "file-text";
}

export function getSelectedFiles(fileInputs) {
    return fileInputs.flatMap(function (input) {
        return Array.from(input.files || []);
    });
}

export function refreshProblemIcons() {
    if (window.lucide) {
        window.lucide.createIcons();
    }
}
