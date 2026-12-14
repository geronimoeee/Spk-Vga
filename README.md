<div align="center">

# Pilih VGA

![PHP](https://img.shields.io/badge/PHP-111111?style=flat-square&logo=php&logoColor=d2ff00)
![MySQL](https://img.shields.io/badge/MySQL-111111?style=flat-square&logo=mysql&logoColor=d2ff00)
![JavaScript](https://img.shields.io/badge/JavaScript-111111?style=flat-square&logo=javascript&logoColor=d2ff00)
![Three.js](https://img.shields.io/badge/Three.js-111111?style=flat-square&logo=threedotjs&logoColor=d2ff00)
![GSAP](https://img.shields.io/badge/GSAP-111111?style=flat-square&logo=greensock&logoColor=d2ff00)

**A decision support system that recommends a graphics card class using the C4.5 decision tree.**

</div>

---
## Screenshots

<img src="docs/screenshots/home.png" alt="Landing page" width="100%">

| Recommendation and decision path | Decision tree |
| :---: | :---: |
| <img src="docs/screenshots/result.png" alt="Recommendation and decision path" width="100%"> | <img src="docs/screenshots/tree.png" alt="Decision tree" width="100%"> |

## How it works

Answer four questions. The system walks a C4.5 decision tree built from the training data, then shows the recommended class, the path that led to it and the cards in that class.

| Attribute | Choices |
| --- | --- |
| Budget | Below Rp3 million, Rp3 to 6 million, above Rp6 million |
| Main use | Office and study, gaming, design and video editing |
| Monitor resolution | HD, Full HD, QHD or higher |
| Power supply | Below 450 W, 450 to 650 W, above 650 W |

Result classes: **Entry**, **Menengah** (mid-range) and **Tinggi** (high-end).

The tree is computed with entropy, information gain, split info and gain ratio in `lib/c45.php`.

## Features

- **Customer:** register, run a consultation, see the decision path and keep a history
- **Admin:** manage graphics card data and training data, and inspect the tree with the root node calculation

## Run it locally

You need [XAMPP](https://www.apachefriends.org/) installed in `C:\xampp`.

1. Double-click `mulai.bat`. It starts MySQL and PHP.
2. The browser opens http://localhost:8000/beranda.php.
3. The `spk_vga` database is created automatically on first run.

### Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `admin123` |
| Customer | `pelanggan` | `pelanggan123` |

Change them before real use. Graphics card data, prices and training data are examples; edit them from the admin menu.

## Structure

```text
.
├── assets/        CSS, JavaScript and libraries
├── lib/
│   ├── app.php    Database, session and layout
│   └── c45.php    C4.5 algorithm
├── database.sql   Schema and sample data
├── mulai.bat      Windows launcher
└── *.php          Pages
```

## Author

**Kaka Anditya Pambayung** · [Portfolio](https://my-porto-kk.vercel.app) · [GitHub](https://github.com/geronimoeee)
