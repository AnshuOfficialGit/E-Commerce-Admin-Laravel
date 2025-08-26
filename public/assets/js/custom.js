const imageUploadInput = document.getElementById("image-upload");
const previewContainer = document.getElementById("preview-container");

imageUploadInput.addEventListener("change", (event) => {
    const files = Array.from(event.target.files);

    files.forEach((file) => {
        const fileReader = new FileReader();

        fileReader.onload = (e) => {
            const previewWrapper = document.createElement("div");
            previewWrapper.classList.add("preview-image-wrapper");

            const imgElement = document.createElement("img");
            imgElement.src = e.target.result;
            imgElement.alt = file.name;
            imgElement.classList.add("preview-image");

            const removeButton = document.createElement("button");
            removeButton.classList.add("remove-icon");
            removeButton.textContent = "✕";

            removeButton.addEventListener("click", () => {
                previewWrapper.remove();
            });

            previewWrapper.appendChild(imgElement);
            previewWrapper.appendChild(removeButton);
            previewContainer.appendChild(previewWrapper);
        };

        fileReader.readAsDataURL(file);
    });
});





