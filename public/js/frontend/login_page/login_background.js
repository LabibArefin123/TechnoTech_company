document.addEventListener("DOMContentLoaded", function () {
    const iconLayer = document.getElementById("architectureIconLayer");

    if (!iconLayer) return;

    const architecturalIcons = [
        "building-2",
        "drafting-compass",
        "compass",
        "ruler",
        "layers",
        "factory",
        "hard-hat",
        "construction",
        "panels-top-left",
        "pencil-ruler",
        "box",
        "landmark",
        "workflow",
        "house",
        "building",
        "layout-dashboard",
        "move-3d",
        "shapes",
    ];

    const iconPositions = [
        { top: "7%", left: "7%", size: 66 },
        { top: "15%", left: "29%", size: 48 },
        { top: "10%", left: "76%", size: 78 },
        { top: "34%", left: "91%", size: 55 },
        { top: "65%", left: "5%", size: 72 },
        { top: "81%", left: "22%", size: 50 },
        { top: "75%", left: "78%", size: 82 },
        { top: "43%", left: "67%", size: 43 },
        { top: "48%", left: "17%", size: 55 },
        { top: "24%", left: "53%", size: 68 },
        { top: "88%", left: "48%", size: 45 },
        { top: "5%", left: "47%", size: 42 },
        { top: "56%", left: "87%", size: 48 },
        { top: "88%", left: "91%", size: 62 },
        { top: "34%", left: "39%", size: 44 },
        { top: "70%", left: "58%", size: 50 },
        { top: "48%", left: "3%", size: 42 },
        { top: "20%", left: "91%", size: 40 },
    ];

    iconPositions.forEach(function (position, index) {
        const iconBox = document.createElement("div");

        iconBox.className = "floating-architecture-icon";

        iconBox.style.top = position.top;
        iconBox.style.left = position.left;
        iconBox.style.width = position.size + "px";
        iconBox.style.height = position.size + "px";

        iconBox.style.setProperty(
            "--float-duration",
            12 + (index % 6) * 2 + "s",
        );

        iconBox.style.setProperty("--float-delay", -index * 0.8 + "s");

        const icon = document.createElement("i");

        icon.setAttribute(
            "data-lucide",
            architecturalIcons[index % architecturalIcons.length],
        );

        iconBox.appendChild(icon);
        iconLayer.appendChild(iconBox);
    });

    // Initialize all Lucide icons.
    if (window.lucide) {
        window.lucide.createIcons();
    }
});
