# WP Canvas

WP Canvas is a customizable WordPress plugin that adds a full-screen `<canvas>` overlay with dynamic JavaScript animations. Perfect for adding visually rich and interactive backgrounds to your WordPress site.

## Features

- Toggle canvas overlay on/off.
- Control canvas opacity.
- Add multiple custom JavaScript animations.
- Use a visual admin panel to manage scripts.
- Randomly rotates animations each page load.
- Supports dynamic pointer interaction.

## Installation

1. Upload the plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **Settings > WP Canvas** to configure the plugin.

## Usage

1. Navigate to **Settings > WP Canvas**.
2. Enable the canvas overlay.
3. Adjust canvas opacity (0 to 1).
4. Add one or more JavaScript scripts that define the visual behavior.

Each script must contain a `run()` function (you only provide the body) that is executed when selected.

## Example Script: Insects

```js
let w, h;
var canvas = document.querySelector("canvas");
const ctx = canvas.getContext("2d"),
  { sin: n, cos: t, PI: e, hypot: r, min: $, max: l } = Math;
function spawn() {
  let c = many(333, () => ({
      x: rnd(innerWidth),
      y: rnd(innerHeight),
      len: 0,
      r: 0,
    })),
    i = many(9, (c) => ({ x: t((c / 9) * e * 2), y: n((c / 9) * e * 2) })),
    a = rnd(100),
    o = rnd(innerWidth),
    _ = rnd(innerHeight),
    d = rnd(innerWidth),
    f = rnd(innerHeight),
    s = rnd(0.8, 0.8),
    x = rnd(0.8, 0.8),
    y = pt(rnd(50, 50), rnd(50, 50)),
    u = innerWidth / rnd(100, 150);
  return {
    follow(c, i) {
      (o = c), (_ = i);
    },
    tick(p) {
      let m = t(p * s + a) * y.x,
        v = n(p * x + a) * y.y,
        g = o + m,
        k = _ + v;
      (d += $(innerWidth / 100, (g - d) / 10)),
        (f += $(innerWidth / 100, (k - f) / 10));
      let C = 0;
      c.forEach((c) => {
        var a;
        let o,
          _ = r(c.x - d, c.y - f),
          s = $(2, innerWidth / _ / 5);
        c.t = 0;
        let x = _ < innerWidth / 10 && C++ < 8;
        x && (s *= 1.5),
          (c.r = s),
          (c.len = l(0, $(c.len + (x ? 0.1 : -0.1), 1))),
          (a = c),
          i.forEach((c) => {
            a.len &&
              drawLine(
                lerp(d + c.x * u, a.x, a.len * a.len),
                lerp(f + c.y * u, a.y, a.len * a.len),
                d + c.x * u,
                f + c.y * u
              );
          }),
          drawCircle(a.x, a.y, a.r);
      });
    },
  };
}
const spiders = many(1, spawn);
function recalc(c, i) {
  (tx = c), (ty = i);
}
function rnd(c = 1, i = 0) {
  return Math.random() * c + i;
}
function drawCircle(c, i, a, o) {
  ctx.beginPath(), ctx.ellipse(c, i, a, a, 0, 0, 2 * e), ctx.fill();
}
function drawLine(c, i, a, o) {
  ctx.beginPath(),
    ctx.moveTo(c, i),
    many(100, (_) => {
      let d = lerp(c, a, (_ = (_ + 1) / 100)),
        f = lerp(i, o, _),
        s = 2 * noise(d / 5 + c, f / 5 + i);
      ctx.lineTo(d + s, f + s);
    }),
    ctx.stroke();
}
function many(c, i) {
  return [...Array(c)].map((c, a) => i(a));
}
function lerp(c, i, a) {
  return c + (i - c) * a;
}
function noise(c, i, a = 101) {
  let o = n(0.3 * c + 1.4 * a + 2 + 2.5 * n(0.4 * i + -1.3 * a + 1)),
    _ = n(0.2 * i + 1.5 * a + 2.8 + 2.3 * n(0.5 * c + -1.2 * a + 0.5));
  return o + _;
}
function pt(c, i) {
  return { x: c, y: i };
}
addEventListener("pointermove", (c) => {
  spiders.forEach((i) => {
    i.follow(c.clientX, c.clientY);
  });
}),
  requestAnimationFrame(function c(i) {
    w !== innerWidth && (w = canvas.width = innerWidth),
      h !== innerHeight && (h = canvas.height = innerHeight),
      (ctx.fillStyle = "#000"),
      drawCircle(0, 0, 10 * w),
      (ctx.fillStyle = ctx.strokeStyle = "#fff"),
      (i /= 1e3),
      spiders.forEach((c) => c.tick(i)),
      requestAnimationFrame(c);
  });
```

## Example Script: Star Shower

```js
var canvas = document.querySelector("canvas"),
  c = canvas.getContext("2d");
function Star() {
  (this.radius = 10 * Math.random() + 5),
    (this.x = this.radius + (canvas.width - 2 * this.radius) * Math.random()),
    (this.y = -10),
    (this.dx = (Math.random() - 0.5) * 20),
    (this.dy = 30),
    (this.gravity = 0.5),
    (this.friction = 0.54),
    (this.update = function () {
      this.y + this.radius + this.dy >= canvas.height - groundHeight
        ? ((this.dy = -this.dy * this.friction),
          (this.dx *= this.friction),
          (this.radius -= 3),
          explosions.push(new Explosion(this)))
        : (this.dy += this.gravity),
        (this.x + this.radius + this.dx >= canvas.width ||
          this.x - this.radius + this.dx < 0) &&
          ((this.dx = -this.dx),
          (this.dx *= this.friction),
          explosions.push(new Explosion(this))),
        (this.x += this.dx),
        (this.y += this.dy),
        this.draw();
      for (var t = 0; t < explosions.length; t++) explosions[t].update();
    }),
    (this.draw = function () {
      c.save(),
        c.beginPath(),
        c.arc(this.x, this.y, Math.abs(this.radius), 0, 2 * Math.PI, !1),
        (c.shadowColor = "#E3EAEF"),
        (c.shadowBlur = 20),
        (c.shadowOffsetX = 0),
        (c.shadowOffsetY = 0),
        (c.fillStyle = "#E3EAEF"),
        c.fill(),
        c.closePath(),
        c.restore();
    });
}
function Particle(t, s, h, a) {
  (this.x = t),
    (this.y = s),
    (this.size = { width: 2, height: 2 }),
    (this.dx = h),
    (this.dy = a),
    (this.gravity = 0.09),
    (this.friction = 0.88),
    (this.timeToLive = 3),
    (this.opacity = 1),
    (this.update = function () {
      this.y + this.size.height + this.dy >= canvas.height - groundHeight
        ? ((this.dy = -this.dy * this.friction), (this.dx *= this.friction))
        : (this.dy += this.gravity),
        (this.x + this.size.width + this.dx >= canvas.width ||
          this.x + this.dx < 0) &&
          ((this.dx = -this.dx), (this.dx *= this.friction)),
        (this.x += this.dx),
        (this.y += this.dy),
        this.draw(),
        (this.timeToLive -= 0.01),
        (this.opacity -= 1 / (this.timeToLive / 0.01));
    }),
    (this.draw = function () {
      c.save(),
        (c.fillStyle = "rgba(227, 234, 239," + this.opacity + ")"),
        (c.shadowColor = "#E3EAEF"),
        (c.shadowBlur = 20),
        (c.shadowOffsetX = 0),
        (c.shadowOffsetY = 0),
        c.fillRect(this.x, this.y, this.size.width, this.size.height),
        c.restore();
    }),
    (this.isAlive = function () {
      return 0 <= this.timeToLive;
    });
}
function Explosion(t) {
  (this.particles = []),
    (this.init = function (t) {
      for (var s = 0; s < 8; s++) {
        var h = { x: (Math.random() - 0.5) * 5, y: (Math.random() - 0.5) * 15 };
        this.particles.push(new Particle(t.x, t.y, h.x, h.y));
      }
    }),
    this.init(t),
    (this.update = function () {
      for (var t = 0; t < this.particles.length; t++)
        this.particles[t].update(),
          !1 == this.particles[t].isAlive() && this.particles.splice(t, 1);
    });
}
function createMountainRange(t, s, h) {
  for (var a = 0; a < t; a++) {
    var n = canvas.width / t;
    c.beginPath(),
      c.moveTo(a * n, canvas.height),
      c.lineTo(a * n + n + 325, canvas.height),
      c.lineTo(a * n + n / 2, canvas.height - s),
      c.lineTo(a * n - 325, canvas.height),
      (c.fillStyle = h),
      c.fill(),
      c.closePath();
  }
}
function MiniStar() {
  (this.x = Math.random() * canvas.width),
    (this.y = Math.random() * canvas.height),
    (this.radius = 3 * Math.random()),
    (this.draw = function () {
      c.save(),
        c.beginPath(),
        c.arc(this.x, this.y, this.radius, 0, 2 * Math.PI, !1),
        (c.shadowColor = "#E3EAEF"),
        (c.shadowBlur = 10 * Math.random() + 10),
        (c.shadowOffsetX = 0),
        (c.shadowOffsetY = 0),
        (c.fillStyle = "white"),
        c.fill(),
        c.closePath(),
        c.restore();
    });
}
(canvas.width = window.innerWidth),
  (canvas.height = window.innerHeight),
  window.addEventListener("resize", function () {
    (canvas.width = window.innerWidth), (canvas.height = window.innerHeight);
  });
var timer = 0,
  stars = [],
  explosions = [],
  groundHeight = 0.15 * canvas.height,
  randomSpawnRate = Math.floor(25 * Math.random() + 60),
  backgroundGradient = c.createLinearGradient(0, 0, 1, canvas.height);
backgroundGradient.addColorStop(0, "#000"),
  backgroundGradient.addColorStop(1, "#000");
for (var miniStars = [], i = 0; i < 50; i++) miniStars.push(new MiniStar());
function animate() {
  window.requestAnimationFrame(animate),
    (c.fillStyle = backgroundGradient),
    c.fillRect(0, 0, canvas.width, canvas.height);
  for (var t = 0; t < miniStars.length; t++) miniStars[t].draw();
  for (var t = 0; t < stars.length; t++)
    stars[t].update(), stars[t].radius <= 0 && stars.splice(t, 1);
  for (var t = 0; t < explosions.length; t++)
    explosions[t].length <= 0 && explosions.splice(t, 1);
  ++timer % randomSpawnRate == 0 &&
    (stars.push(new Star()),
    (randomSpawnRate = Math.floor(10 * Math.random() + 75)));
}
animate();
```

## Changelog

### 1.9

- Feature: Add ability to create and manage multiple canvas scripts.
- Feature: Automatically randomize canvas script each page load.
- Enhancement: CodeMirror integration for editing scripts.
- Fix: Sanitization improvements for script inputs.

## Author

**Mahfuz Hasan**
Email: [khmfuz@gmail.com](mailto:khmfuz@gmail.com)

## License

This plugin is licensed under the [GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html).
