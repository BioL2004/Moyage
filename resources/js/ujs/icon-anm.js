const rotate = document.querySelector(".rotate-anm");
const button = document.getElementById("more");
const box = document.getElementById("box");
const text = document.getElementById("more-text");

let open = false;

button.addEventListener("click", () => {

    if (open) {

        gsap.to(box, {
            height: "4.5em",
            duration: 0.5
        });

        gsap.to(rotate, {
            rotation: 0,
            duration: 0.5
        });

        text.textContent = "mehr";

    } else {

        gsap.to(box, {
            height: box.scrollHeight,
            duration: 0.5
        });

        gsap.to(rotate, {
            rotation: 180,
            duration: 0.5
        });

        text.textContent = "weniger";

    }

    open = !open;

});
