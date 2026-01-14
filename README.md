# Serene

This branch adds a **dark, stylish, fun donation hero section** for a Laravel + Tailwind CSS project, including an **inline SVG mascot**.

## What was added

- `resources/views/components/donation-hero.blade.php` — reusable hero component
- `resources/views/welcome.blade.php` — demo page using the component
- `routes/web.php` — demo route (`/`) rendering the page

## How to use in your Laravel app

1. Copy `resources/views/components/donation-hero.blade.php` into your project.
2. Render it anywhere (typically inside your main layout):

```blade
<x-donation-hero
    headline="Fuel real change—one joyful donation at a time."
    subheadline="Meet Serene the squirrel: a tiny mascot with big gratitude."
    primary-cta-href="{{ route('donate') }}"
    secondary-cta-href="#impact"
    :goal-amount="25000"
    :raised-amount="18740"
    :donor-count="1248"
/>
```

You can customize the copy, numbers, and links via props.