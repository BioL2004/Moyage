import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.118/build/three.module.js';
import { GLTFLoader } from 'https://cdn.jsdelivr.net/npm/three@0.118/examples/jsm/loaders/GLTFLoader.js';
import gsap from "https://esm.run/gsap";
import ScrollTrigger from "https://esm.run/gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

const container = document.getElementById('Scene');
const scene = new THREE.Scene();

let germany, bayern, mixer;
let bayernMesh = null;
let meshes = [];

// Kamera
const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
camera.position.set(0, 5, 0);
camera.lookAt(0, 0, 0);

// Renderer
const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
renderer.setSize(container.clientWidth, container.clientHeight);
container.appendChild(renderer.domElement);

// Licht
const dir = new THREE.DirectionalLight(0xffffff, 1);
dir.position.set(5, 5, 5);
scene.add(dir);

const ambient = new THREE.AmbientLight(0xffffff, 0.5);
scene.add(ambient);

// Raycaster
const raycaster = new THREE.Raycaster();
const mouse = new THREE.Vector2();
let hovered = null;

// Bayern laden (zuerst unsichtbar)
const loader = new GLTFLoader();

loader.load('/images/model/bayern.glb', (gltf) => {
    bayern = gltf.scene;
    const box = new THREE.Box3().setFromObject(bayern);
    const center = box.getCenter(new THREE.Vector3());
    bayern.position.sub(center);

    const size = box.getSize(new THREE.Vector3());
    const scaleFactor = 6 / Math.max(size.x, size.y, size.z);
    bayern.scale.setScalar(scaleFactor);
    bayern.visible = false;

    bayern.traverse((child) => {
        if (child.isMesh) {
            child.material = new THREE.MeshStandardMaterial({
                color: 0x001d75,
                metalness: 0.1,
                roughness: 0.8
            });
            meshes.push(child);
        }
    });

    scene.add(bayern);
});

// Deutschland laden
loader.load('/images/model/germany.glb', (gltf) => {
    germany = gltf.scene;
    const box = new THREE.Box3().setFromObject(germany);
    const center = box.getCenter(new THREE.Vector3());
    germany.position.sub(center);

    const size = box.getSize(new THREE.Vector3());
    const scaleFactor = 6 / Math.max(size.x, size.y, size.z);
    germany.scale.setScalar(scaleFactor);

    // 🔹 Speichern für später
    germany.userData.scaleFactor = scaleFactor;

    germany.traverse((child) => {
        if (child.isMesh) {
            child.material = new THREE.MeshStandardMaterial({
                color: 0x001d75,
                metalness: 0.1,
                roughness: 0.8
            });
            meshes.push(child);
            if (child.name === "Bayern") bayernMesh = child;
        }
    });

    scene.add(germany);

    if (gltf.animations.length > 0) {
        mixer = new THREE.AnimationMixer(germany);
        mixer.clipAction(gltf.animations[0]).play();
    }

    setupScrollAnimations();
});

function setupScrollAnimations() {
    // 1️⃣ Drehung + Bayern-Highlight
    ScrollTrigger.create({
        trigger: "#c2t2",
        start: "top 70%",
        end: "bottom 40%",
        onEnter: () => {
            if (germany) {
                gsap.to(germany.rotation, { x:Math.PI * -0.25, y: Math.PI * 0.125, duration: 2 });
                gsap.to(germany.position, { z: -0.5, duration: 1.5 }, "<");
            }
            if (bayernMesh) bayernMesh.material.color.set(0x809fff);
        },
        onLeaveBack: () => {
            if (germany) {
                gsap.to(germany.rotation, { x: 0, y: 0, duration: 2 });
                gsap.to(germany.position, { z: 0, duration: 2 }, "<");
            }
            if (bayernMesh) bayernMesh.material.color.set(0x001d75);
        }
    });

    // 2️⃣ Wechsel: Deutschland → Bayern
    ScrollTrigger.create({
        trigger: "#c2t2-1",
        start: "top 70%",
        end: "bottom 40%",
        onEnter: () => {
            if (germany) gsap.to(germany.scale, { x: 0.001, y: 0.001, z: 0.001, duration: 1 });
            if (bayern) {
                bayern.visible = true;
                gsap.fromTo(bayern.scale, { x: 0.001, y: 0.001, z: 0.001 }, { x: 5, y: 5, z: 5, duration: 1 });
            }
        },
        onLeaveBack: () => {
            if (bayern) {
                gsap.to(bayern.scale, { x: 0.001, y: 0.001, z: 0.001, duration: 1, onComplete: () => bayern.visible = false });
            }
            gsap.to(germany.scale, {
                    x: germany.userData.scaleFactor,
                    y: germany.userData.scaleFactor,
                    z: germany.userData.scaleFactor,
                    duration: 1
            });
        }
    });
}

// Hover-Effekt
window.addEventListener('mousemove', (event) => {
    const rect = renderer.domElement.getBoundingClientRect();
    mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
    mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;
});

// Sichtbarkeitsprüfung
let isSceneVisible = false;
new IntersectionObserver((entries) => {
    entries.forEach(entry => isSceneVisible = entry.isIntersecting);
}, { threshold: 0.5 }).observe(container);

// Animation Loop
function animate() {
    requestAnimationFrame(animate);
    if (meshes.length > 0) {
        raycaster.setFromCamera(mouse, camera);
        const intersects = raycaster.intersectObjects(meshes, true);
        if (intersects.length > 0) {
            const first = intersects[0].object;
            if (hovered !== first) {
                if (hovered) hovered.material.color.set(0x001d75);
                hovered = first;
                hovered.material.color.set(0x809fff);
                console.log("Hovering over:", hovered.name);
            }
        } else {
            if (hovered) hovered.material.color.set(0x001d75);
            hovered = null;
        }
    }
    if (mixer) mixer.update(0.01);
    if (isSceneVisible) renderer.render(scene, camera);
}
animate();

window.addEventListener('resize', () => {
    camera.aspect = container.clientWidth / container.clientHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(container.clientWidth, container.clientHeight);
});
