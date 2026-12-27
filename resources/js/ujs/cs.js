document.addEventListener("DOMContentLoaded", () => {
  const tl = gsap.timeline({ repeat: -1, defaults: { ease: "power2.inOut" } });

  const texts = ["#ct1", "#ct2", "#ct3"];

  texts.forEach((id, i) => {
    const next = texts[(i + 1) % texts.length];

    tl.set(id, { display: "block", rotationX: 0, opacity: 1 })
      .to(id, { rotationX: 90, opacity: 0, duration: 0.6, delay: 1 })
      .set(id, { display: "none" })
      .set(next, { display: "block", rotationX: -90, opacity: 0 })
      .to(next, { rotationX: 0, opacity: 1, duration: 0.6 });
  });
});
