(function () {
  // Abort on touch/mobile devices
  if ("ontouchstart" in window || navigator.maxTouchPoints > 0) return;

  // Read CSS variable for smoothness
  var lerp =
    parseFloat(
      getComputedStyle(document.documentElement).getPropertyValue(
        "--cursor-smoothness"
      )
    ) || 0.15;

  // Create elements
  var dot = document.createElement("div");
  dot.className = "cursor-dot";
  var ring = document.createElement("div");
  ring.className = "cursor-ring";
  document.body.appendChild(dot);
  document.body.appendChild(ring);

  // Activate custom cursor (hides default)
  document.documentElement.classList.add("custom-cursor-active");

  var mouseX = -100,
    mouseY = -100,
    ringX = -100,
    ringY = -100,
    isVisible = false;

  // Hover targets
  var hoverSelector =
    'a, button, input[type="submit"], .elementor-button, [role="button"], .wp-block-button__link';

  // Track mouse position
  document.addEventListener("mousemove", function (e) {
    mouseX = e.clientX;
    mouseY = e.clientY;
    if (!isVisible) {
      isVisible = true;
      dot.classList.add("is-visible");
      ring.classList.add("is-visible");
    }
  });

  // Hide when mouse leaves viewport
  document.addEventListener("mouseleave", function () {
    isVisible = false;
    dot.classList.remove("is-visible");
    ring.classList.remove("is-visible");
  });
  document.addEventListener("mouseenter", function () {
    isVisible = true;
    dot.classList.add("is-visible");
    ring.classList.add("is-visible");
  });

  // Hover detection via event delegation
  document.addEventListener(
    "mouseover",
    function (e) {
      if (e.target.closest(hoverSelector)) {
        ring.classList.add("is-hover");
      }
    },
    true
  );
  document.addEventListener(
    "mouseout",
    function (e) {
      if (e.target.closest(hoverSelector)) {
        ring.classList.remove("is-hover");
      }
    },
    true
  );

  // Click effect
  document.addEventListener("mousedown", function () {
    ring.classList.add("is-click");
  });
  document.addEventListener("mouseup", function () {
    ring.classList.remove("is-click");
  });

  // Animation loop
  function render() {
    ringX += (mouseX - ringX) * lerp;
    ringY += (mouseY - ringY) * lerp;

    dot.style.left = mouseX + "px";
    dot.style.top = mouseY + "px";
    ring.style.left = ringX + "px";
    ring.style.top = ringY + "px";

    requestAnimationFrame(render);
  }
  requestAnimationFrame(render);
})();
