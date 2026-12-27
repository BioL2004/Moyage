import gsap from "https://esm.run/gsap";
import ScrollTrigger from "https://esm.run/gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

document.addEventListener("DOMContentLoaded", () => {
  const texts = ["#c2t1", "#c2t1-0", "#c2t1-1", "#c2t2", "#c2t2-1", "#c2t3", "#c2t4"];

  texts.forEach((selector, i) => {
    const element = document.querySelector(selector);
    const next = texts[i + 1] ? document.querySelector(texts[i + 1]) : null;

    // Sicherstellen, dass Text komplett unsichtbar bleibt
    gsap.set(element, { opacity: 0, y: 50 });

    // IntersectionObserver für Fade-In
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          gsap.to(element, { opacity: 1, y: 0, duration: 1 });
          obs.unobserve(element); // nur einmal Fade-In
        }
      });
    }, { threshold: 0.1 });

    observer.observe(element);
  });
});
