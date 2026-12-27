import * as THREE from "https://cdn.jsdelivr.net/npm/three@0.118/build/three.module.js";
import { GLTFLoader } from "https://cdn.jsdelivr.net/npm/three@0.118/examples/jsm/loaders/GLTFLoader.js";
import gsap from "https://esm.run/gsap";

const container = document.getElementById("scene-container");
const overlay = document.getElementById("hide-div");
const scene = new THREE.Scene();

const hasOverlay = !!overlay;

if (!container) {
  console.warn('Three: #scene-container not found');
  // Script beenden, damit nichts crasht
  throw new Error('#scene-container not found');
}

const camera = new THREE.PerspectiveCamera(
    75,
    container.clientWidth / container.clientHeight,
    0.1,
    1000
);
camera.position.set(0, 0, 10);

const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
renderer.setClearColor(0x000000, 0); // Transparent
renderer.setSize(container.clientWidth, container.clientHeight);
container.appendChild(renderer.domElement);

// Lights
const dirLight = new THREE.DirectionalLight(0xffffff, 1);
dirLight.position.set(0, 2.5, 5);
scene.add(dirLight);

const ambient = new THREE.AmbientLight(0xffffff, 0.5);
scene.add(ambient);

let model = null;
let head = null;
let arm_l = null;
let arm_r = null;

// Load GLB
const loader = new GLTFLoader();

loader.load("/images/model/Hello.glb", (gltf) => {
    model = gltf.scene;
    scene.add(model);

    model.traverse((obj) => {
        if (obj.isMesh) {
            if (obj.material.map) obj.material.map = null;
            obj.material.color.set(0x809fff);
            obj.material.needsUpdate = true;
        };
    });

    // Head auswählen
    head = model.getObjectByName("Head");
    arm_l = model.getObjectByName("Arm_l");
    arm_r = model.getObjectByName("Arm_r");

    // Start animations NOW
    startGSAP();
});

// ---- GSAP Animations ----
function startGSAP() {
  if (!head) return;

  gsap.to(head.position, { y: head.position.y - 0.5, duration: 2, repeat: -1, yoyo: true, ease: "sine.inOut" });
  gsap.to(head.rotation, { y: "+=0.3", duration: 3, repeat: -1, yoyo: true, ease: "sine.inOut" });

  if (arm_r) gsap.to(arm_r.rotation, { z: "-=0.125", duration: 2, repeat: -1, yoyo: true, ease: "sine.inOut" }, "<");
  if (arm_l) gsap.to(arm_l.rotation, { z: "+=0.125", duration: 2, repeat: -1, yoyo: true, ease: "sine.inOut" }, "<");
}

function animate() {
    requestAnimationFrame(animate);
    renderer.render(scene, camera);
}
animate();

window.addEventListener("resize", () => {
    camera.aspect = container.clientWidth / container.clientHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(container.clientWidth, container.clientHeight);
});


container.addEventListener("mouseenter", () => {
    gsap.to(overlay, {
        opacity: 1,
        duration: 0.6,
        ease: "power2.out"
    });
});

container.addEventListener("mouseleave", () => {
    gsap.to(overlay, {
        opacity: 0,
        duration: 0.6,
        ease: "power2.out"
    });
});

container.addEventListener("click", () => {
  if (!arm_l || !arm_r) return;

  gsap.to(arm_l.rotation, { z: "+=1.5", duration: 0.75 });
  gsap.to(arm_r.rotation, { z: "-=1.5", duration: 0.75 }, "<");
});
