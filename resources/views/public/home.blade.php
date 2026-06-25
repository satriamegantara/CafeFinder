@extends('layouts.app')

@section('title', 'CafeFinder - Temukan Kafe Impian di Purwokerto & Purbalingga')

@push('styles')
    <style>
        /* Base overrides for Home Page */
        body {
            background-color: var(--bg-cream);
        }

        /* Hero Section Redesign */
        .hero-wrapper {
            background: var(--latte-medium);
            padding: clamp(3rem, 8vh, 8rem) 0 clamp(2.5rem, 6vh, 6rem);
            border-radius: 0;
            margin-bottom: clamp(2rem, 4vh, 5rem);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            margin-left: calc(50% - 50vw);
        }

        .hero-wrapper::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: clamp(300px, 50vw, 600px);
            height: clamp(300px, 50vw, 600px);
            background: radial-gradient(circle, rgba(255, 255, 255, 0.18) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 4.5rem;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        @media (max-width: 992px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 3.5rem;
            }
        }

        @media (max-width: 640px) {
            .hero-grid {
                gap: 2.5rem;
            }

            .hero-wrapper {
                min-height: auto;
                padding-top: clamp(2.5rem, 6vh, 5rem);
                padding-bottom: clamp(2rem, 5vh, 4rem);
            }
        }

        .hero-left {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.25rem;
            background: rgba(74, 52, 42, 0.07);
            border: 1.5px solid rgba(74, 52, 42, 0.12);
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--coffee-dark);
            margin-bottom: 1.75rem;
            box-shadow: 0 2px 8px rgba(74, 52, 42, 0.02);
        }

        .hero-title {
            font-size: clamp(2.5rem, 5.25vw, 4.25rem);
            font-weight: 800;
            line-height: 1.12;
            color: var(--coffee-dark);
            margin-bottom: 1.5rem;
            letter-spacing: -0.03em;
        }

        .hero-subtitle {
            font-size: 1.125rem;
            color: rgba(60, 38, 26, 0.82);
            margin-bottom: 2.75rem;
            line-height: 1.65;
            max-width: 550px;
        }

        .hero-search-container {
            background: var(--white);
            padding: 0.45rem 0.45rem 0.45rem 1.25rem;
            border-radius: 9999px;
            box-shadow: 0 16px 40px rgba(74, 52, 42, 0.08);
            width: 100%;
            max-width: 540px;
            margin-bottom: 0.5rem;
            border: 1px solid rgba(74, 52, 42, 0.04);
        }

        .hero-search {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            width: 100%;
        }

        .hero-search input {
            flex: 1;
            border: none;
            font-size: 0.95rem;
            background: transparent;
            font-family: inherit;
            color: var(--coffee-dark);
            font-weight: 500;
        }

        .hero-search input:focus {
            outline: none;
        }

        .hero-search button {
            background: var(--coffee-dark);
            color: var(--white);
            border-radius: 9999px;
            padding: 0.8rem 1.85rem;
            font-weight: 700;
            font-size: 0.9375rem;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(37, 23, 16, 0.22);
            transition: all 0.3s;
        }

        .hero-search button:hover {
            background: var(--coffee-darker);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 23, 16, 0.3);
        }

        .hero-right {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .hero-image-wrapper {
            width: 100%;
            height: clamp(280px, 40vh, 460px);
            border-radius: clamp(20px, 3vw, 36px);
            overflow: hidden;
            box-shadow: 0 24px 56px rgba(74, 52, 42, 0.16);
            border: 6px solid var(--white);
        }

        .hero-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .floating-recommend-card {
            position: absolute;
            bottom: 2rem;
            left: 2rem;
            right: 2rem;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 22px;
            padding: 1.15rem 1.6rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 12px 35px rgba(37, 23, 16, 0.12);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .floating-recommend-card:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 16px 40px rgba(37, 23, 16, 0.18);
        }

        .rec-badge {
            font-size: 0.725rem;
            font-weight: 800;
            color: var(--primary-light);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.35rem;
        }

        .rec-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--coffee-dark);
            letter-spacing: -0.01em;
        }

        .rec-arrow-btn {
            width: 40px;
            height: 40px;
            background: var(--coffee-dark);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(37, 23, 16, 0.15);
        }

        .floating-recommend-card:hover .rec-arrow-btn {
            background: var(--coffee-darker);
            transform: scale(1.08);
        }

        /* Category Pills Styles */
        .categories-wrapper {
            margin-bottom: 5.5rem;
        }

        .categories-scroll {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding: 0.5rem 0.25rem;
            scrollbar-width: none;
        }

        .categories-scroll::-webkit-scrollbar {
            display: none;
        }

        .category-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.8rem 1.6rem;
            background: var(--white);
            border: 1.5px solid rgba(74, 52, 42, 0.08);
            border-radius: 9999px;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--coffee-dark);
            white-space: nowrap;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(74, 52, 42, 0.02);
        }

        .category-pill:hover {
            background: var(--coffee-dark);
            border-color: var(--coffee-dark);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(74, 52, 42, 0.16);
        }

        .category-pill i {
            font-size: 0.95rem;
        }

        .category-pill.active {
            background: var(--coffee-dark);
            color: var(--white);
            border-color: var(--coffee-dark);
            box-shadow: 0 6px 14px rgba(74, 52, 42, 0.18);
        }

        .category-pill.active:hover {
            background: var(--coffee-darker);
            border-color: var(--coffee-darker);
        }

        /* Section Header Redesign */
        .section-header-redesign {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 2.75rem;
        }

        .section-header-redesign h2 {
            font-size: 2.35rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .section-header-redesign p {
            color: var(--gray-500);
            font-size: 1.05rem;
        }

        .view-all-link {
            font-weight: 800;
            color: var(--coffee-dark);
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s;
            font-size: 0.95rem;
            border-bottom: 1.5px solid var(--coffee-dark);
            padding-bottom: 2px;
        }

        .view-all-link:hover {
            opacity: 0.8;
            transform: translateX(3px);
        }

        /* Asymmetric Cards Grid */
        .asymmetric-grid {
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            gap: 2.5rem;
            margin-bottom: 6rem;
        }

        @media (max-width: 992px) {
            .asymmetric-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }
        }

        .grid-left {
            display: flex;
        }

        .grid-right {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
        }

        /* Large Card Design */
        .card-large {
            background: var(--white);
            border-radius: 32px;
            overflow: hidden;
            position: relative;
            width: 100%;
            min-height: 540px;
            box-shadow: 0 12px 35px rgba(74, 52, 42, 0.05);
            border: 1px solid rgba(74, 52, 42, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .card-large-image {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .card-large-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-large:hover .card-large-image img {
            transform: scale(1.06);
        }

        .card-large::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(37, 23, 16, 0.92) 0%, rgba(37, 23, 16, 0.45) 50%, transparent 100%);
            z-index: 1;
        }

        .card-large-content {
            position: relative;
            z-index: 2;
            padding: 2.5rem;
            color: var(--white);
        }

        .card-large-badges {
            position: absolute;
            top: 2rem;
            left: 2rem;
            right: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 2;
        }

        .badge-pill {
            padding: 0.5rem 1.15rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .badge-populer {
            background: var(--white);
            color: var(--coffee-dark);
        }

        .badge-distance {
            background: rgba(37, 23, 16, 0.6);
            color: var(--white);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .card-large-title {
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 0.75rem;
            color: var(--white);
            letter-spacing: -0.01em;
        }

        .card-large-rating {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .card-large-rating i {
            color: var(--warning);
        }

        .card-large-meta {
            font-size: 0.875rem;
            opacity: 0.9;
            display: flex;
            gap: 0.5rem;
        }

        .card-large:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 50px rgba(74, 52, 42, 0.12);
        }

        /* Horizontal Card Design */
        .card-horizontal {
            background: var(--white);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(74, 52, 42, 0.04);
            border: 1px solid rgba(74, 52, 42, 0.06);
            display: flex;
            height: 230px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        @media (max-width: 640px) {
            .card-horizontal {
                flex-direction: column;
                height: auto;
            }

            .card-horizontal-image {
                width: 100% !important;
                height: 180px;
            }
        }

        .card-horizontal:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 45px rgba(74, 52, 42, 0.1);
        }

        .card-horizontal-image {
            width: 40%;
            position: relative;
            overflow: hidden;
            background-color: var(--gray-100);
        }

        .card-horizontal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .card-horizontal:hover .card-horizontal-image img {
            transform: scale(1.06);
        }

        .card-horizontal-body {
            flex: 1;
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .badge-baru {
            background: rgba(74, 52, 42, 0.06);
            color: var(--primary);
            align-self: flex-start;
            margin-bottom: 0.5rem;
        }

        .card-horizontal-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 0.5rem;
            letter-spacing: -0.01em;
        }

        .card-horizontal-desc {
            font-size: 0.9rem;
            color: var(--gray-500);
            margin-bottom: 1.15rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-horizontal-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(74, 52, 42, 0.05);
            padding-top: 0.85rem;
        }

        .card-facility-icons {
            display: flex;
            gap: 0.85rem;
            color: var(--gray-500);
            font-size: 0.95rem;
        }

        /* Small Card Design */
        .card-small-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }

        @media (max-width: 640px) {
            .card-small-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        .card-small {
            background: var(--white);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(74, 52, 42, 0.04);
            border: 1px solid rgba(74, 52, 42, 0.06);
            display: flex;
            flex-direction: column;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .card-small:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 45px rgba(74, 52, 42, 0.1);
        }

        .card-small-image {
            height: 170px;
            overflow: hidden;
            position: relative;
        }

        .card-small-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .card-small:hover .card-small-image img {
            transform: scale(1.06);
        }

        .card-small-body {
            padding: 1.35rem 1.6rem;
        }

        .card-small-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 0.35rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            letter-spacing: -0.01em;
        }

        .card-small-rating {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.85rem;
            color: var(--gray-500);
        }

        .card-small-rating i {
            color: var(--warning);
        }

        /* Trending Section Redesign */
        .trending-banner {
            background: var(--latte-deep);
            border-radius: 40px;
            padding: 5rem;
            margin-bottom: 6rem;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 4rem;
            align-items: center;
            overflow: hidden;
            position: relative;
            box-shadow: 0 24px 60px rgba(74, 52, 42, 0.08);
        }

        @media (max-width: 992px) {
            .trending-banner {
                grid-template-columns: 1fr;
                padding: 3.5rem;
                gap: 3.5rem;
            }
        }

        .trending-left {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .badge-trending {
            background: var(--primary);
            color: var(--white);
            margin-bottom: 1.5rem;
        }

        .trending-title {
            font-size: 2.35rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 2.75rem;
            letter-spacing: -0.02em;
        }

        .trending-list {
            display: flex;
            flex-direction: column;
            gap: 2.25rem;
            width: 100%;
        }

        .trending-item {
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .trending-item:hover {
            transform: translateX(6px);
        }

        .trending-number {
            width: 40px;
            height: 40px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            color: var(--coffee-dark);
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(74, 52, 42, 0.06);
        }

        .trending-details {
            display: flex;
            flex-direction: column;
        }

        .trending-name {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin-bottom: 0.25rem;
            letter-spacing: -0.01em;
        }

        .trending-desc {
            font-size: 0.9rem;
            color: rgba(60, 38, 26, 0.85);
            line-height: 1.55;
        }

        .trending-right {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            width: 100%;
        }

        .slanted-card {
            background: var(--white);
            border: 12px solid var(--white);
            border-radius: 32px;
            width: 85%;
            max-width: 350px;
            height: 310px;
            overflow: hidden;
            box-shadow: 0 28px 64px rgba(74, 52, 42, 0.25);
            transform: rotate(4deg);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .slanted-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 18px;
            transition: transform 0.5s;
        }

        .trending-right:hover .slanted-card {
            transform: rotate(2deg) translateY(-8px);
            box-shadow: 0 35px 75px rgba(74, 52, 42, 0.3);
        }

        .trending-right:hover .slanted-card img {
            transform: scale(1.05);
        }

        /* CTA Section modern styling */
        .cta-section-modern {
            background: linear-gradient(135deg, var(--coffee-dark) 0%, var(--coffee-darker) 100%);
            border-radius: 40px;
            padding: 5.5rem 3.5rem;
            text-align: center;
            color: var(--white);
            position: relative;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(37, 23, 16, 0.22);
        }

        .cta-section-modern::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .cta-title-redesign {
            font-size: 2.35rem;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 1.25rem;
            letter-spacing: -0.02em;
            position: relative;
            z-index: 1;
        }

        .cta-subtitle-redesign {
            font-size: 1.125rem;
            opacity: 0.88;
            margin-bottom: 2.75rem;
            max-width: 520px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }

        /* Modal Wizard styling overrides */
        .recommend-modal {
            position: fixed;
            inset: 0;
            background: rgba(37, 23, 16, 0.65);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1.5rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .recommend-modal.show {
            display: flex;
            opacity: 1;
        }

        .modal-content {
            background: var(--bg-cream);
            border-radius: 32px;
            width: 100%;
            max-width: 580px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(37, 23, 16, 0.35);
            position: relative;
            transform: translateY(30px);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(74, 52, 42, 0.08);
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - 3rem);
        }

        .recommend-modal.show .modal-content {
            transform: translateY(0);
        }

        .modal-header {
            padding: 1.75rem 2rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(74, 52, 42, 0.06);
            flex-shrink: 0;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--coffee-dark);
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            margin: 0;
        }

        .modal-title i {
            color: var(--primary);
        }

        .modal-close {
            background: rgba(74, 52, 42, 0.06);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--coffee-dark);
            font-size: 1.5rem;
            transition: all 0.2s;
            line-height: 1;
            flex-shrink: 0;
        }

        .modal-close:hover {
            background: rgba(74, 52, 42, 0.12);
        }

        .modal-body {
            padding: 1.75rem 2rem;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            flex: 1;
            min-height: 0;
        }

        .step-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--coffee-dark);
            margin: 0 0 1.25rem 0;
        }

        .options-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.85rem;
            margin-bottom: 0;
        }

        @media (max-width: 480px) {
            .options-list {
                grid-template-columns: 1fr;
            }
        }

        .option-btn {
            background: var(--white);
            border: 1.5px solid rgba(74, 52, 42, 0.1);
            border-radius: 16px;
            padding: 1.1rem 0.85rem;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--coffee-dark);
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 90px;
        }

        /* Wizard step visibility */
        .wizard-step {
            display: none;
        }

        .wizard-step.active {
            display: block;
            animation: fadeInStep 0.3s ease;
        }

        @keyframes fadeInStep {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .option-btn:hover {
            border-color: var(--primary);
            background: rgba(74, 52, 42, 0.02);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(74, 52, 42, 0.05);
        }

        .option-btn.selected {
            border-color: var(--primary);
            background: rgba(220, 115, 84, 0.08);
            color: var(--primary);
            box-shadow: 0 4px 12px rgba(220, 115, 84, 0.15);
        }

        .option-btn i {
            font-size: 1.25rem;
            color: rgba(74, 52, 42, 0.4);
            transition: color 0.2s;
        }

        .option-btn.selected i {
            color: var(--primary);
        }

        .modal-footer {
            padding: 1rem 2rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(74, 52, 42, 0.06);
            flex-shrink: 0;
            background: var(--bg-cream);
            gap: 1rem;
        }

        .modal-footer-left {
            flex: 1;
        }

        .modal-footer-center {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .modal-footer-right {
            flex: 1;
            display: flex;
            justify-content: flex-end;
        }

        .wizard-progress {
            display: flex;
            gap: 0.4rem;
            justify-content: center;
        }

        .progress-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(74, 52, 42, 0.15);
            transition: all 0.3s;
        }

        .progress-dot.active {
            background: var(--primary);
            width: 22px;
            border-radius: 4px;
        }

        .wizard-prev-btn {
            background: rgba(74, 52, 42, 0.06);
            color: var(--coffee-dark);
            border: none;
            border-radius: 50px;
            padding: 0.55rem 1.1rem;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            justify-self: start;
        }

        .wizard-prev-btn:hover {
            background: rgba(74, 52, 42, 0.12);
        }

        .wizard-prev-btn.invisible {
            visibility: hidden;
            display: inline-flex;
            pointer-events: none;
        }

        .wizard-submit-btn {
            background: var(--coffee-dark);
            color: var(--white);
            border: none;
            border-radius: 50px;
            padding: 0.65rem 1.25rem;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(37, 23, 16, 0.2);
            justify-self: end;
            white-space: nowrap;
        }

        .wizard-submit-btn:hover {
            background: var(--coffee-darker);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 23, 16, 0.28);
        }

        .wizard-submit-btn.hidden {
            display: none;
        }
        .wizard-loading {
            text-align: center;
            padding: 2.5rem 1rem;
        }

        .wizard-loading-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .wizard-loading-title {
            font-weight: 700;
            color: var(--coffee-dark);
            margin: 0 0 0.5rem 0;
            font-size: 1.1rem;
        }

        .wizard-loading-text {
            color: var(--gray-500);
            font-size: 0.875rem;
            margin: 0;
        }

        /* Results step */
        .wizard-result-header {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--coffee-dark);
            margin: 0 0 0.5rem 0;
            letter-spacing: -0.01em;
        }

        .wizard-result-subtitle {
            color: var(--gray-500);
            font-size: 0.9rem;
            margin: 0 0 1.25rem 0;
        }

        #wizard-result-card {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .wizard-result-item {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid rgba(74, 52, 42, 0.08);
            padding: 1.25rem;
            box-shadow: 0 8px 25px rgba(74, 52, 42, 0.04);
            text-decoration: none;
            color: inherit;
            display: block;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .wizard-result-item:hover {
            border-color: var(--primary);
            box-shadow: 0 12px 30px rgba(220, 115, 84, 0.12);
            transform: translateY(-2px);
        }

        .wizard-result-link-text {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--primary);
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            transition: color 0.2s;
        }

        .wizard-result-item:hover .wizard-result-link-text {
            color: var(--coffee-dark);
        }

        .wizard-result-inner {
            display: flex;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        .wizard-result-image {
            width: 130px;
            height: 110px;
            border-radius: 14px;
            overflow: hidden;
            background: var(--gray-200);
            flex-shrink: 0;
        }

        .wizard-result-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .wizard-result-info {
            flex: 1;
            min-width: 180px;
        }

        .wizard-result-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }

        .wizard-result-vibe {
            font-size: 0.75rem;
            font-weight: 800;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .wizard-result-name {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--coffee-dark);
            margin: 0.1rem 0 0 0;
            letter-spacing: -0.01em;
        }

        .match-score-badge {
            background: #E6FDF4;
            color: #047857;
            font-weight: 800;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .wizard-result-address {
            font-size: 0.8rem;
            color: var(--gray-500);
            display: flex;
            align-items: center;
            gap: 0.3rem;
            margin: 0 0 0.5rem 0;
        }

        .wizard-result-rating {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .wizard-result-stars {
            display: flex;
            gap: 0.1rem;
        }

        .wizard-result-stars i {
            color: #F59E0B;
            font-size: 0.85rem;
        }

        .wizard-result-stars i.empty {
            color: var(--gray-300);
        }

        .wizard-result-rating-value {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--coffee-dark);
        }

        .wizard-result-rating-count {
            font-size: 0.8rem;
            color: var(--gray-400);
        }

        .wizard-result-empty {
            text-align: center;
            padding: 2rem 1rem;
            color: var(--coffee-dark);
            opacity: 0.7;
        }

        .wizard-result-empty i {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            display: block;
        }

        .wizard-result-link-wrap {
            display: flex;
            justify-content: flex-end;
        }

        .wizard-result-link {
            background: var(--primary);
            color: var(--white);
            border-radius: 50px;
            padding: 0.7rem 1.75rem;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 6px 20px rgba(220, 115, 84, 0.3);
            transition: all 0.25s;
        }

        .wizard-result-link:hover {
            background: var(--coffee-dark);
            transform: translateY(-1px);
        }
    </style>
@endpush

@section('content')
    {{-- Hero Section Redesign --}}
    <div class="hero-wrapper">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-left">
                    <div class="hero-badge">
                        <i class="fas fa-sparkles" style="color: var(--primary-light);"></i>
                        @auth
                            Halo, {{ explode(' ', Auth::user()->name)[0] }}!
                        @else
                            Halo, Penjelajah Kopi!
                        @endauth
                    </div>
                    <h1 class="hero-title">Temukan Ruang Terbaik Untuk Ide Kamu Hari Ini.</h1>
                    <p class="hero-subtitle">Ada {{ $totalCafes ?? 0 }} kafe terdaftar dengan Wi-Fi kencang di sekitar
                        Purwokerto & Purbalingga yang mungkin kamu suka. Mau ngerjain tugas atau sekedar santai?</p>

                    <div class="hero-search-container">
                        <form action="{{ route('cafes.index') }}" method="GET" class="hero-search">
                            <i class="fas fa-search" style="color: var(--gray-400); margin-left: 0.25rem;"></i>
                            <input type="text" name="search" placeholder="Cari nama kafe, area, atau vibes...">
                            <button type="submit">Cari</button>
                        </form>
                    </div>

                    <div style="margin-top: 1.15rem; font-size: 0.9rem; font-weight: 700; color: var(--coffee-dark);">
                        <span style="opacity: 0.7;">Bingung pilih yang mana?</span>
                        @auth
                            <span onclick="openWizard()"
                                style="color: var(--primary); cursor: pointer; display: inline-flex; align-items: center; gap: 0.35rem; margin-left: 0.25rem; transition: opacity 0.2s;"
                                onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                                <i class="fas fa-magic"></i> Coba Asisten Kopi Pintar
                            </span>
                        @else
                            <a href="{{ route('login') }}"
                                style="color: var(--primary); text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem; margin-left: 0.25rem; transition: opacity 0.2s;"
                                onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                                <i class="fas fa-magic"></i> Coba Asisten Kopi Pintar
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="hero-right">
                    <div class="hero-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1498804103079-a6351b050096?w=800"
                            alt="Beautiful Cafe Design">
                    </div>

                    @if($featuredCafes && $featuredCafes->count() > 0)
                        @php $heroRec = $featuredCafes->first(); @endphp
                        <a href="{{ route('cafes.show', $heroRec) }}" class="floating-recommend-card">
                            <div>
                                <div class="rec-badge">Rekomendasi Hari Ini</div>
                                <div class="rec-title">{{ $heroRec->name }}</div>
                            </div>
                            <div class="rec-arrow-btn">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        {{-- Categories / Interactive Pills --}}
        <div class="categories-wrapper">
            <div class="categories-scroll">
                <a href="{{ route('cafes.index') }}"
                    class="category-pill {{ !request('facilities') && !request('vibes') ? 'active' : '' }}">
                    <i class="fas fa-th"></i> Semua
                </a>
                <a href="{{ route('cafes.index', ['vibes' => ['Work-friendly']]) }}"
                    class="category-pill {{ is_array(request('vibes')) && in_array('Work-friendly', request('vibes')) ? 'active' : '' }}">
                    <i class="fas fa-laptop"></i> Work-Friendly
                </a>
                <a href="{{ route('cafes.index', ['facilities' => [8]]) }}"
                    class="category-pill {{ is_array(request('facilities')) && in_array(8, request('facilities')) ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Meeting Space
                </a>
                <a href="{{ route('cafes.index', ['vibes' => ['Aesthetic']]) }}"
                    class="category-pill {{ is_array(request('vibes')) && in_array('Aesthetic', request('vibes')) ? 'active' : '' }}">
                    <i class="fas fa-camera"></i> Instagrammable
                </a>
                <a href="{{ route('cafes.index', ['facilities' => [3]]) }}"
                    class="category-pill {{ is_array(request('facilities')) && in_array(3, request('facilities')) ? 'active' : '' }}">
                    <i class="fas fa-sun"></i> Outdoor
                </a>
                <a href="{{ route('cafes.index', ['facilities' => [9]]) }}"
                    class="category-pill {{ is_array(request('facilities')) && in_array(9, request('facilities')) ? 'active' : '' }}">
                    <i class="fas fa-paw"></i> Pet Friendly
                </a>
            </div>
        </div>

        {{-- Spesial Untuk Kamu Section --}}
        <section style="margin-bottom: 5.5rem;">
            <div class="section-header-redesign">
                <div>
                    <h2>Spesial Untuk Kamu</h2>
                    <p>Berdasarkan kafe dengan rating dan tingkat kenyamanan nugas terbaik.</p>
                </div>
                <a href="{{ route('cafes.index') }}" class="view-all-link">
                    Lihat Semua <i class="fas fa-chevron-right" style="font-size: 0.8rem;"></i>
                </a>
            </div>

            @if($featuredCafes && $featuredCafes->count() >= 4)
                @php $spesialCafes = $featuredCafes->slice(0, 4); @endphp
                <div class="asymmetric-grid">
                    <!-- Left Column (Large Card) -->
                    <div class="grid-left">
                        @php $largeCafe = $spesialCafes[0]; @endphp
                        <div class="card-large" onclick="window.location.href='{{ route('cafes.show', $largeCafe) }}'">
                            <div class="card-large-image">
                                <img src="{{ $largeCafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800' }}"
                                    alt="{{ $largeCafe->name }}">
                            </div>
                            <div class="card-large-badges">
                                <span class="badge-pill badge-populer">Terpopuler</span>
                                <span class="badge-pill badge-distance">
                                    <i class="fas fa-location-arrow" style="font-size: 0.7rem; margin-right: 0.25rem;"></i>
                                    {{ round(0.5 + (sin($largeCafe->id) + 1.0) * 1.5, 1) }} km
                                </span>
                            </div>
                            <div class="card-large-content">
                                <h3 class="card-large-title">{{ $largeCafe->name }}</h3>
                                <div class="card-large-rating">
                                    <i class="fas fa-star"></i>
                                    <strong>{{ number_format($largeCafe->average_rating, 1) }}</strong>
                                    <span style="opacity: 0.85; margin-left: 0.25rem;">({{ $largeCafe->review_count }}
                                        Ulasan)</span>
                                </div>
                                <div class="card-large-meta">
                                    <span>{{ $largeCafe->vibe_array[0] ?? 'Cozy' }}</span>
                                    <span>•</span>
                                    <span>{{ $largeCafe->city }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column (Wide Card + 2 Small Cards Grid) -->
                    <div class="grid-right">
                        <!-- Wide Horizontal Card -->
                        @php $wideCafe = $spesialCafes[1]; @endphp
                        <div class="card-horizontal" onclick="window.location.href='{{ route('cafes.show', $wideCafe) }}'">
                            <div class="card-horizontal-image">
                                <img src="{{ $wideCafe->image ?? 'https://images.unsplash.com/photo-1493857671505-72967e2e2760?w=800' }}"
                                    alt="{{ $wideCafe->name }}">
                            </div>
                            <div class="card-horizontal-body">
                                <span class="badge badge-baru">Baru</span>
                                <h3 class="card-horizontal-title">{{ $wideCafe->name }}</h3>
                                <p class="card-horizontal-desc">{{ Str::limit($wideCafe->description, 110) }}</p>
                                <div class="card-horizontal-footer">
                                    <div
                                        style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.85rem; font-weight: 800; color: var(--coffee-dark);">
                                        <i class="fas fa-star" style="color: var(--warning);"></i>
                                        <span>{{ number_format($wideCafe->average_rating, 1) }}</span>
                                    </div>
                                    <div class="card-facility-icons">
                                        @foreach($wideCafe->facilities->take(3) as $fac)
                                            <i class="fas fa-{{ $fac->icon }}" title="{{ $fac->name }}"></i>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2 Small Cards Grid -->
                        <div class="card-small-grid">
                            <!-- Small Card 1 -->
                            @php $smallCafe1 = $spesialCafes[2]; @endphp
                            <div class="card-small" onclick="window.location.href='{{ route('cafes.show', $smallCafe1) }}'">
                                <div class="card-small-image">
                                    <img src="{{ $smallCafe1->image ?? 'https://images.unsplash.com/photo-1511920170033-f8396924c348?w=500' }}"
                                        alt="{{ $smallCafe1->name }}">
                                </div>
                                <div class="card-small-body">
                                    <h3 class="card-small-title">{{ $smallCafe1->name }}</h3>
                                    <div class="card-small-rating">
                                        <i class="fas fa-star"></i>
                                        <strong>{{ number_format($smallCafe1->average_rating, 1) }}</strong>
                                        <span
                                            style="margin-left: 0.25rem; color: var(--gray-400);">({{ $smallCafe1->review_count }})</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Small Card 2 -->
                            @php $smallCafe2 = $spesialCafes[3]; @endphp
                            <div class="card-small" onclick="window.location.href='{{ route('cafes.show', $smallCafe2) }}'">
                                <div class="card-small-image">
                                    <img src="{{ $smallCafe2->image ?? 'https://images.unsplash.com/photo-1559925393-8be0ec4767c8?w=500' }}"
                                        alt="{{ $smallCafe2->name }}">
                                </div>
                                <div class="card-small-body">
                                    <h3 class="card-small-title">{{ $smallCafe2->name }}</h3>
                                    <div class="card-small-rating">
                                        <i class="fas fa-star"></i>
                                        <strong>{{ number_format($smallCafe2->average_rating, 1) }}</strong>
                                        <span
                                            style="margin-left: 0.25rem; color: var(--gray-400);">({{ $smallCafe2->review_count }})</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                {{-- Fallback Card Grid --}}
                <div class="cafe-card-grid"
                    style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2rem; margin-bottom: 5rem;">
                    @forelse($featuredCafes ?? [] as $cafe)
                        <div class="card-small" onclick="window.location.href='{{ route('cafes.show', $cafe) }}'">
                            <div class="card-small-image" style="height: 180px;">
                                <img src="{{ $cafe->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600' }}"
                                    alt="{{ $cafe->name }}">
                            </div>
                            <div class="card-small-body">
                                <h3 class="card-small-title">{{ $cafe->name }}</h3>
                                <div class="card-small-rating">
                                    <i class="fas fa-star"></i>
                                    <strong>{{ number_format($cafe->average_rating, 1) }}</strong>
                                    <span>({{ $cafe->review_count }} Ulasan)</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="grid-column: span 3; text-align: center; padding: 4rem; color: var(--gray-400);">
                            <i class="fas fa-store" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>Belum ada kafe yang tersedia</p>
                        </div>
                    @endforelse
                </div>
            @endif
        </section>

        {{-- Trending Section --}}
        @php
            $trendingCafes = collect();
            if ($featuredCafes && $featuredCafes->count() > 0) {
                $trendingCafes = $featuredCafes->slice(3, 3);
                if ($trendingCafes->count() < 3) {
                    $trendingCafes = $featuredCafes->slice(0, min(3, $featuredCafes->count()));
                }
            }
        @endphp

        @if($trendingCafes->count() > 0)
            <div class="trending-banner">
                <div class="trending-left">
                    <span class="badge badge-pill badge-trending">Lagi Rame!</span>
                    <h2 class="trending-title">Trending Minggu Ini di Purwokerto</h2>
                    <div class="trending-list">
                        @foreach($trendingCafes as $cafe)
                            <a href="{{ route('cafes.show', $cafe) }}" class="trending-item">
                                <div class="trending-number">{{ $loop->iteration }}</div>
                                <div class="trending-details">
                                    <span class="trending-name">{{ $cafe->name }}</span>
                                    <span class="trending-desc">{{ Str::limit($cafe->description, 90) }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="trending-right">
                    <a href="{{ route('cafes.show', $trendingCafes->first()) }}" class="slanted-card">
                        <img src="{{ $trendingCafes->first()->image ?? 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600' }}"
                            alt="{{ $trendingCafes->first()->name }}">
                    </a>
                </div>
            </div>
        @endif

        {{-- CTA Section Redesign --}}
        <section style="margin-bottom: 2rem;">
            <div class="cta-section-modern">
                <h2 class="cta-title-redesign">Siap Menemukan Tempat Nongkrong Baru?</h2>
                <p class="cta-subtitle-redesign">Daftarkan akun gratis untuk membookmark kafe ke wishlist Anda dan menulis
                    review.</p>
                @guest
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <a href="{{ route('register') }}" class="btn btn-lg"
                            style="background: var(--white); color: var(--coffee-dark); font-weight: 700; border-radius: 50px;">
                            <i class="fas fa-user-plus"></i>
                            Daftar Gratis
                        </a>
                    </div>
                @else
                    <a href="{{ route('cafes.index') }}" class="btn btn-lg"
                        style="background: var(--white); color: var(--coffee-dark); font-weight: 700; border-radius: 50px;">
                        Jelajahi Kafe Sekarang
                        <i class="fas fa-arrow-right"></i>
                    </a>
                @endguest
            </div>
        </section>
    </div>

    {{-- Recommendation Wizard Modal --}}
    @auth
    <div class="recommend-modal" id="recommendWizard">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-magic"></i>
                    Rekomendasi Kafe Otomatis
                </h3>
                <button class="modal-close" onclick="closeWizard()">&times;</button>
            </div>
            <div class="modal-body">
                <!-- STEP 1: City Selection -->
                <div class="wizard-step active" id="step-1">
                    <h4 class="step-title">1. Pilih Lokasi Kafe yang Diinginkan</h4>
                    <div class="options-list">
                        <button class="option-btn" onclick="selectWizardValue('city', 'Purwokerto', 1)">
                            <i class="fas fa-map-marker-alt"></i>
                            Purwokerto
                        </button>
                        <button class="option-btn" onclick="selectWizardValue('city', 'Purbalingga', 1)">
                            <i class="fas fa-map-marker-alt"></i>
                            Purbalingga
                        </button>
                    </div>
                </div>

                <!-- STEP 2: Budget Selection -->
                <div class="wizard-step" id="step-2">
                    <h4 class="step-title">2. Pilih Estimasi Anggaran</h4>
                    <div class="options-list">
                        <button class="option-btn" onclick="selectWizardValue('budget', '$', 2)">
                            <i class="fas fa-wallet"></i>
                            &lt; Rp 25rb
                        </button>
                        <button class="option-btn" onclick="selectWizardValue('budget', '$$', 2)">
                            <i class="fas fa-wallet"></i>
                            Rp 25rb - 50rb
                        </button>
                        <button class="option-btn" onclick="selectWizardValue('budget', '$$$', 2)">
                            <i class="fas fa-wallet"></i>
                            Rp 50rb - 100rb
                        </button>
                        <button class="option-btn" onclick="selectWizardValue('budget', '$$$$', 2)">
                            <i class="fas fa-wallet"></i>
                            &gt; Rp 100rb
                        </button>
                    </div>
                </div>

                <!-- STEP 3: Vibe Selection -->
                <div class="wizard-step" id="step-3">
                    <h4 class="step-title">3. Pilih Suasana Kafe</h4>
                    <div class="options-list">
                        <button class="option-btn" onclick="selectWizardValue('suasana', 'Work-friendly', 3)">
                            <i class="fas fa-laptop-code"></i>
                            Work-friendly (Nugas)
                        </button>
                        <button class="option-btn" onclick="selectWizardValue('suasana', 'Aesthetic', 3)">
                            <i class="fas fa-camera"></i>
                            Aesthetic (Foto-foto)
                        </button>
                        <button class="option-btn" onclick="selectWizardValue('suasana', 'Cozy', 3)">
                            <i class="fas fa-couch"></i>
                            Cozy (Santai)
                        </button>
                        <button class="option-btn" onclick="selectWizardValue('suasana', 'Minimalist', 3)">
                            <i class="fas fa-border-none"></i>
                            Minimalist (Tenang)
                        </button>
                    </div>
                </div>

                <!-- STEP 4: Facilities Selection (Multi-select) -->
                <div class="wizard-step" id="step-4">
                    <h4 class="step-title">4. Fasilitas Wajib</h4>
                    <div class="options-list">
                        <button class="option-btn fac-option" data-id="WiFi Cepat"
                            onclick="toggleWizardFacility('WiFi Cepat')">
                            <i class="fas fa-wifi"></i>
                            WiFi Cepat
                        </button>
                        <button class="option-btn fac-option" data-id="Power Outlet"
                            onclick="toggleWizardFacility('Power Outlet')">
                            <i class="fas fa-plug"></i>
                            Colokan Listrik
                        </button>
                        <button class="option-btn fac-option" data-id="Outdoor Seating"
                            onclick="toggleWizardFacility('Outdoor Seating')">
                            <i class="fas fa-sun"></i>
                            Area Outdoor
                        </button>
                        <button class="option-btn fac-option" data-id="Smoking Area"
                            onclick="toggleWizardFacility('Smoking Area')">
                            <i class="fas fa-smoking"></i>
                            Area Merokok
                        </button>
                    </div>
                </div>

                <!-- STEP LOADING -->
                <div class="wizard-step" id="step-loading">
                    <div class="wizard-loading">
                        <i class="fas fa-circle-notch fa-spin wizard-loading-icon"></i>
                        <h3 class="wizard-loading-title">Mencari Kafe Terbaik...</h3>
                        <p class="wizard-loading-text" id="loading-text"></p>
                    </div>
                </div>

                <!-- STEP RESULTS -->
                <div class="wizard-step" id="step-results">
                    <h3 class="wizard-result-header">Pilihan Sempurna Untukmu!</h3>
                    <p class="wizard-result-subtitle">Berdasarkan kriteria yang kamu pilih, ini kafe yang paling cocok:</p>

                    <div id="wizard-result-card">
                        <!-- JS akan mengisinya -->
                    </div>

                    <div class="wizard-result-link-wrap" style="display: flex; gap: 0.75rem; justify-content: flex-end; flex-wrap: wrap;">
                        <button onclick="restartWizard()" class="wizard-result-link" style="background: transparent; color: var(--coffee-dark); border: 1.5px solid rgba(74, 52, 42, 0.15); box-shadow: none;">
                            <i class="fas fa-redo"></i> Cari Lagi
                        </button>
                        <button onclick="closeWizard()" class="wizard-result-link">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>

            <div class="modal-footer" id="wizardFooter" style="display:flex;">
                <div class="modal-footer-left">
                    <button class="wizard-prev-btn invisible" id="prevBtn" onclick="prevStep()">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>
                </div>
                <div class="modal-footer-center">
                    <div class="wizard-progress">
                        <span class="progress-dot active"></span>
                        <span class="progress-dot"></span>
                        <span class="progress-dot"></span>
                        <span class="progress-dot"></span>
                    </div>
                </div>
                <div class="modal-footer-right">
                    <button class="wizard-submit-btn" id="submitBtn" onclick="submitWizard()">
                        Cari Rekomendasi
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endauth
@endsection

            @push('scripts')
                <script>
                    // AJAX Bookmark Favorites
                    function toggleFavorite(button, cafeId) {
                        button.disabled = true;
                        fetch(`/cafes/${cafeId}/favorite`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            }
                        })
                            .then(response => {
                                if (response.status === 401) {
                                    window.location.href = "{{ route('login') }}";
                                    return;
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (data) {
                                    const icon = button.querySelector('i');
                                    if (data.active) {
                                        button.classList.add('active');
                                        icon.className = 'fas fa-heart text-red-500';
                                    } else {
                                        button.classList.remove('active');
                                        icon.className = 'far fa-heart';
                                    }
                                }
                            })
                            .catch(err => console.error(err))
                            .finally(() => {
                                button.disabled = false;
                            });
                    }

                    function promptLogin() {
                        if (confirm('Anda perlu masuk (login) terlebih dahulu untuk membookmark kafe favorit. Ingin login sekarang?')) {
                            window.location.href = "{{ route('login') }}";
                        }
                    }

                    // Recommendation Wizard Logic
                    let wizardData = {
                        city: '',
                        budget: '',
                        suasana: '',
                        facilities: []
                    };
                    let currentWizardStep = 1;

                    function openWizard() {
                        document.getElementById('recommendWizard').classList.add('show');
                        restartWizard();
                    }

                    function closeWizard() {
                        document.getElementById('recommendWizard').classList.remove('show');
                    }

                    function selectWizardValue(field, value, step) {
                        wizardData[field] = value;

                        // Highlight selection
                        const stepDiv = document.getElementById(`step-${step}`);
                        const buttons = stepDiv.querySelectorAll('.option-btn');
                        buttons.forEach(btn => {
                            if (btn.innerText.includes(value) || btn.innerHTML.includes(value)) {
                                btn.classList.add('selected');
                            } else {
                                btn.classList.remove('selected');
                            }
                        });

                        // Automatically go to next step
                        setTimeout(() => {
                            goToStep(step + 1);
                        }, 300);
                    }

                    function toggleWizardFacility(facName) {
                        const index = wizardData.facilities.indexOf(facName);
                        const optionBtn = document.querySelector(`.fac-option[data-id="${facName}"]`);

                        if (index > -1) {
                            wizardData.facilities.splice(index, 1);
                            optionBtn.classList.remove('selected');
                        } else {
                            wizardData.facilities.push(facName);
                            optionBtn.classList.add('selected');
                        }
                    }

                    function goToStep(step) {
                        document.querySelectorAll('.wizard-step').forEach(s => s.classList.remove('active'));

                        currentWizardStep = step;
                        const prevBtn = document.getElementById('prevBtn');
                        const submitBtn = document.getElementById('submitBtn');

                        if (step <= 4) {
                            document.getElementById(`step-${step}`).classList.add('active');
                            document.querySelectorAll('.progress-dot').forEach((dot, idx) => {
                                if (idx + 1 === step) {
                                    dot.classList.add('active');
                                } else {
                                    dot.classList.remove('active');
                                }
                            });
                            document.getElementById('wizardFooter').style.display = 'flex';

                            if (step > 1) {
                                prevBtn.classList.remove('invisible');
                            } else {
                                prevBtn.classList.add('invisible');
                            }

                            if (step === 4) {
                                submitBtn.classList.remove('hidden');
                            } else {
                                submitBtn.classList.add('hidden');
                            }
                        } else if (step === 'loading') {
                            document.getElementById('step-loading').classList.add('active');
                            document.getElementById('wizardFooter').style.display = 'none';
                        } else if (step === 'results') {
                            document.getElementById('step-results').classList.add('active');
                            document.getElementById('wizardFooter').style.display = 'none';
                        }
                    }

                    function prevStep() {
                        if (currentWizardStep > 1) {
                            goToStep(currentWizardStep - 1);
                        }
                    }

                    function restartWizard() {
                        wizardData = {
                            city: '',
                            budget: '',
                            suasana: '',
                            facilities: []
                        };
                        // Reset selections classes
                        document.querySelectorAll('.option-btn').forEach(btn => btn.classList.remove('selected'));
                        goToStep(1);
                    }

                    function submitWizard() {
                        goToStep('loading');

                        const loadingTexts = [
                            "Menganalisis budget dan lokasi...",
                            "Mengevaluasi fasilitas colokan & wifi...",
                            "Menghitung skor kecocokan kafe..."
                        ];
                        let textIdx = 0;
                        const interval = setInterval(() => {
                            if (textIdx < loadingTexts.length) {
                                document.getElementById('loading-text').innerText = loadingTexts[textIdx];
                                textIdx++;
                            }
                        }, 600);

                        // Call our FR-003 endpoint!
                        const queryParams = new URLSearchParams({
                            limit: 5,
                            city: wizardData.city,
                            budget: wizardData.budget,
                            suasana: wizardData.suasana,
                            fasilitas: wizardData.facilities.join(',')
                        });

                        fetch(`/api/cafes/recommendations?${queryParams.toString()}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                            .then(async res => {
                                // Jika unauthorized, arahkan ke login
                                if (res.status === 401) {
                                    clearInterval(interval);
                                    closeWizard();
                                    window.location.href = '{{ route('login') }}';
                                    return null;
                                }
                                return res.json();
                            })
                            .then(res => {
                                if (!res) return; // sudah di-redirect
                                clearInterval(interval);
                                if (res.data && res.data.length > 0) {
                                    const bestCafes = res.data.slice(0, 3);
                                    showWizardResults(bestCafes);
                                } else {
                                    document.getElementById('wizard-result-card').innerHTML = `
                                        <div class="wizard-result-empty">
                                            <i class="fas fa-frown"></i>
                                            <p>Maaf, tidak ada kafe yang mendekati kriteria Anda.</p>
                                        </div>
                                    `;
                                    goToStep('results');
                                }
                            })
                            .catch(err => {
                                clearInterval(interval);
                                console.error(err);
                                goToStep(4);
                            });
                    }

                    function showWizardResults(cafes) {
                        const resultCard = document.getElementById('wizard-result-card');
                        let html = '';

                        cafes.forEach(cafe => {
                            const relevance = cafe.score_relevance || 100;

                            let stars = '';
                            const ratingNum = parseFloat(cafe.rating);
                            for (let i = 1; i <= 5; i++) {
                                if (i <= Math.round(ratingNum)) {
                                    stars += '<i class="fas fa-star"></i>';
                                } else {
                                    stars += '<i class="far fa-star empty"></i>';
                                }
                            }

                            html += `
                                <a href="/cafes/${cafe.id}" class="wizard-result-item">
                                    <div class="wizard-result-inner">
                                        <div class="wizard-result-image">
                                            <img src="${cafe.image || 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=400'}" alt="${cafe.name}">
                                        </div>
                                        <div class="wizard-result-info">
                                            <div class="wizard-result-top">
                                                <div>
                                                    <div class="wizard-result-vibe">${cafe.vibe || 'Recommended'}</div>
                                                    <h3 class="wizard-result-name">${cafe.name}</h3>
                                                </div>
                                                <span class="match-score-badge">
                                                    <i class="fas fa-check-circle"></i>
                                                    ${relevance}% Cocok
                                                </span>
                                            </div>

                                            <p class="wizard-result-address">
                                                <i class="fas fa-map-marker-alt"></i> ${cafe.address}, ${cafe.city}
                                            </p>

                                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.5rem;">
                                                <div class="wizard-result-rating">
                                                    <span class="wizard-result-stars">${stars}</span>
                                                    <span class="wizard-result-rating-value">${cafe.rating}</span>
                                                    <span class="wizard-result-rating-count">(${cafe.review_count} ulasan)</span>
                                                </div>
                                                <span class="wizard-result-link-text">
                                                    Lihat Detail <i class="fas fa-chevron-right"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            `;
                        });

                        resultCard.innerHTML = html;
                        goToStep('results');
                    }
                </script>

                @if(auth()->check() && (!method_exists(auth()->user(), 'isAdmin') || !auth()->user()->isAdmin()))
                    @if(!session()->has('onboarding_shown'))
                        @php session()->put('onboarding_shown', true); @endphp
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                setTimeout(function() {
                                    if(typeof openWizard === 'function') {
                                        openWizard();
                                    }
                                }, 800);
                            });
                        </script>
                    @endif
                @endif
            @endpush