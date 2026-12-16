document.addEventListener("DOMContentLoaded", function () {
    const imageInputs = [
        {
            input: document.getElementById("image_1"),
            preview: document.getElementById("previewBox1"),
        },
        {
            input: document.getElementById("image_2"),
            preview: document.getElementById("previewBox2"),
        },
    ];

    imageInputs.forEach(function (item) {
        if (!item.input || !item.preview) {
            return;
        }

        item.input.addEventListener("change", function (event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith("image/")) {
                alert("Please select a valid image file.");
                item.input.value = "";
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                item.preview.innerHTML = "";

                const image = document.createElement("img");
                image.src = e.target.result;
                image.alt = "Selected image preview";

                item.preview.appendChild(image);
                item.preview.classList.add("has-image");
            };

            reader.readAsDataURL(file);
        });
    });
});
