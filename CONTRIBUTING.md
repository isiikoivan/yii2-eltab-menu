```markdown
# Contributing to yii2-eltab-menu

First off, thank you for taking the time to contribute! It is community contributions like yours that keep this extension robust, optimized, and reliable for everyone.

To maintain package stability, prevent accidental downtime on Packagist, and preserve strict backward compatibility, this project enforces a structured, gated branching pipeline. Please review the guidelines below before submitting your changes.

---

## Our Development Pipeline

All code modifications must transition sequentially through our protected branches:



1. **Feature Branches (`feature/*` or `fix/*`):** This is where you write code, fix bugs, and add enhancements. Direct pushes to `uat` or `main` are restricted by GitHub Branch Protection rules.
2. **The UAT Branch (`uat`):** The staging and integration testing environment. Changes are aggregated here and thoroughly tested against real-world applications to verify that active tab tracking and state persistence layers function harmoniously.
3. **The Main Branch (`main`):** Production-stable source code. This branch mirrors what is currently indexed and active on Packagist.

---

## How to Submit Your Contribution

### 1. Fork and Clone the Repository
Click the **Fork** button at the top of this repository to create an isolated copy under your own GitHub account. Clone your fork locally to your development environment:

```bash
git clone [https://github.com/YOUR_USERNAME/yii2-eltab-menu.git](https://github.com/YOUR_USERNAME/yii2-eltab-menu.git)
cd yii2-eltab-menu

```

### 2. Create a Dedicated Feature Branch

Always branch out from the latest upstream `uat` state. Give your branch a descriptive, structural name:

```bash
# Ensure you are basing your work on the staging branch
git checkout -b feature/your-feature-name origin/uat

```

### 3. Write Your Code (Enforcing Compatibility)

This package is meticulously designed to work seamlessly across a wide variety of server environments. Your changes must adhere to these structural guardrails:

* **PHP Version Compatibility:** Your source modifications must be fully backward-compatible from **PHP 5.6 all the way up to PHP 8.x+**. Do *not* utilize modern syntax exclusive to newer versions (e.g., avoid typed properties, arrow functions `fn()`, or null coalescing operators `??`). Utilize legacy-safe `isset()`, ternary operations, and classic array structures.
* **Decoupling Constraints:** Keep the visual style definitions enclosed safely within the asset registration wrappers and make sure parsing engines avoid framework memory bloat.

### 4. Commit and Push

Commit your code with concise, descriptive commit messages:

```bash
git add .
git commit -m "fix: resolve edge case multi-pass route tracking parameters mismatch"
git push origin feature/your-feature-name

```

### 5. Open a Pull Request targeting `uat`

Navigate back to the original `isiikoivan/yii2-eltab-menu` repository on GitHub. You will see a banner prompting you to open a Pull Request.

> ⚠️ **CRITICAL:** When configuring your Pull Request, verify that your **Base Branch** target drop-down is set explicitly to **`uat`**, *not* `main`.

---

## Pull Request Checklist

Before submitting, please verify that your PR fulfills the following criteria:

* [ ] Your code runs flawlessly without syntax adjustments on PHP 5.6, 7.4, and 8.x.
* [ ] Your changes do not introduce duplicate active state selections (Pass 1 explicit logic must always short-circuit Pass 2 fallback string sniffing).
* [ ] The PR points directly to the `uat` branch as its target destination.
* [ ] Any modifications to layout styles are nested securely within the protected asset manager blocks.

---

## After Your PR is Merged

Once your code is successfully validated and merged into `uat`, it will go through final testing. At the conclusion of the testing cycle, a maintainer will merge `uat` into `main` and mint a new version release tag (e.g., `v1.2.1`), pushing the update directly to live developers via Packagist automatically!

```

```