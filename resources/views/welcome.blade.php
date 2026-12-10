<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sakurami Flowers') }}</title>
    <meta name="description" content="Sakurami Flowers — descubra um universo de flores.">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@400;500;600&display=swap');

        :root {
            --cream: #faf7ef;
            --pink: #ed78a5;
            --pink-light: #f3b6cf;
            --ink: #625f54;
            --muted: #8b877b;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 42% 58%;
        }

        /* Identidade visual da marca */
        .brand-side {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 28px;
            background: var(--cream);
        }
        .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .brand-flower {
            width: min(310px, 75%);
            aspect-ratio: 1;
            object-fit: cover;
            border-radius: 50%;
            mix-blend-mode: multiply;
            -webkit-mask-image: radial-gradient(circle, #000 48%, transparent 73%);
            mask-image: radial-gradient(circle, #000 48%, transparent 73%);
        }
        .brand-name {
            margin: -5px 0 0;
            color: var(--pink);
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(3.5rem, 6vw, 6rem);
            font-weight: 400;
            line-height: .83;
            letter-spacing: -.025em;
        }
        .brand-caption {
            margin: 13px 0 0;
            color: var(--pink);
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .55em;
            text-transform: uppercase;
            transform: translateX(.27em);
        }

        /* Área principal */
        .welcome-side {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 30px clamp(24px, 4vw, 66px) 28px;
            background:
                linear-gradient(rgba(250,247,239,.12), rgba(250,247,239,.12)),
                url('https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=2000&q=90')
                center / cover no-repeat;
            isolation: isolate;
        }
        .welcome-side::before {
            content: "";
            position: absolute;