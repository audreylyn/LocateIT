//lazy loading
document.addEventListener("DOMContentLoaded", () => {
    const bgImage = document.querySelector('#bg-image');
    const highResImage = new Image();

    highResImage.src = "/public/images/plv-bg-2.png";
    highResImage.onload = () => {
        bgImage.computedStyleMap.opacity = "0";

        setTimeout(() => {
            bgImage.src = highResImage.src;
            bgImage.style.opacity = "1";
        }, 300);
    }
})