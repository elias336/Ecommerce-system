@php use Illuminate\Support\Facades\Storage; @endphp
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | Admin Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* ==========================================================================
           CSS VARIABLES & THEME SYSTEM
           ========================================================================== */
        :root {
            /* Primary Colors */
            --primary-50: #f0f3ff;
            --primary-100: #e0e7ff;
            --primary-200: #c7d2fe;
            --primary-300: #a5b4fc;
            --primary-400: #818cf8;
            --primary-500: #6366f1;
            --primary-600: #4f46e5;
            --primary-700: #4338ca;
            --primary-800: #3730a3;
            --primary-900: #312e81;

            /* Gradient System */
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-primary-hover: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-success: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --gradient-warning: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --gradient-danger: linear-gradient(135deg, #ff0844 0%, #ffb199 100%);
            --gradient-info: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --gradient-purple: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-teal: linear-gradient(135deg, #17ead9 0%, #6078ea 100%);
            --gradient-orange: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            --gradient-pink: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);

            /* Glass Morphism */
            --glass-bg-light: rgba(255, 255, 255, 0.12);
            --glass-border-light: rgba(255, 255, 255, 0.2);
            --glass-shadow-light: 0 8px 32px rgba(31, 38, 135, 0.1);

            /* Spacing System */
            --space-xs: 0.5rem;
            --space-sm: 1rem;
            --space-md: 1.5rem;
            --space-lg: 2rem;
            --space-xl: 3rem;
            --space-2xl: 4rem;

            /* Border Radius */
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-2xl: 24px;
            --radius-3xl: 32px;
            --radius-full: 9999px;

            /* Shadows */
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.07);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.15);
            --shadow-2xl: 0 25px 50px rgba(0, 0, 0, 0.2);
            --shadow-inner: inset 0 2px 4px rgba(0, 0, 0, 0.06);

            /* Transitions */
            --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-base: 300ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 500ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-bounce: 600ms cubic-bezier(0.68, -0.55, 0.265, 1.55);

            /* Layout */
            --sidebar-width: 260px;
            --sidebar-collapsed: 70px;
            --header-height: 80px;
            --sidebar-bg: #ffffff;
            --sidebar-text: #1f2937;
            --sidebar-text-light: #6b7280;
            --sidebar-hover: #f3f4f6;
            --sidebar-active: #6366f1;
            --sidebar-border: #e5e7eb;

            /* Typography */
            --font-primary: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-secondary: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;

            /* Light Theme Variables */
            --body-bg: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            --text-color: #2d3748;
            --card-bg: #ffffff;
            --header-bg: rgba(255, 255, 255, 0.95);
            --table-header-bg: #f8f9fa;
            --table-row-even: #ffffff;
            --table-row-odd: #f9f9f9;
            --border-color: #e5e7eb;
        }

        :root[data-theme="dark"] {
            /* Dark Theme Variables */
            --body-bg: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
            --text-color: #e2e8f0;
            --card-bg: rgba(30, 30, 46, 0.95);
            --header-bg: rgba(26, 26, 46, 0.95);
            --table-header-bg: #4a5568;
            --table-row-even: #2d3748;
            --table-row-odd: #2a4365;
            --border-color: #4a5568;

            --glass-bg-light: rgba(30, 30, 46, 0.25);
            --glass-border-light: rgba(255, 255, 255, 0.08);
            --glass-shadow-light: 0 8px 32px rgba(0, 0, 0, 0.3);

            --sidebar-bg: #111827;
            --sidebar-text: #f9fafb;
            --sidebar-text-light: #9ca3af;
            --sidebar-hover: #1f2937;
            --sidebar-active: #818cf8;
            --sidebar-border: #374151;
        }

        /* ==========================================================================
           RESET & BASE STYLES
           ========================================================================== */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
            height: 100%;
        }

        body {
            font-family: var(--font-primary);
            font-weight: 400;
            line-height: 1.6;
            color: var(--text-color);
            background: var(--body-bg);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            transition: background 0.3s ease, color 0.3s ease;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 15% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 85% 30%, rgba(118, 75, 162, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 50% 80%, rgba(67, 97, 238, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        /* ==========================================================================
           TYPOGRAPHY
           ========================================================================== */
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-secondary);
            font-weight: 700;
            line-height: 1.2;
            color: inherit;
        }

        .text-gradient {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
            animation: textShimmer 3s ease-in-out infinite;
        }

        /* ==========================================================================
           UTILITY CLASSES
           ========================================================================== */
        .glass {
            background: var(--glass-bg-light);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border-light);
            box-shadow: var(--glass-shadow-light);
        }

        .hover-lift {
            transition: transform var(--transition-base), box-shadow var(--transition-base);
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        .hover-glow {
            position: relative;
            transition: box-shadow var(--transition-base);
        }

        .hover-glow:hover {
            box-shadow: 0 0 30px rgba(102, 126, 234, 0.3);
        }

        .ripple {
            position: relative;
            overflow: hidden;
        }

        .ripple::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .ripple:active::after {
            width: 300px;
            height: 300px;
        }

        /* ==========================================================================
           SIDEBAR - WHITE BACKGROUND WITH ARROW STYLE
           ========================================================================== */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar-bg);
            z-index: 1100;
            transition: all 0.3s ease;
            overflow: hidden;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            border-right: 1px solid var(--sidebar-border);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }

        .sidebar-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid var(--sidebar-border);
            background: var(--sidebar-bg);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
        }

        .brand-logo {
            width: 36px;
            height: 36px;
            background: var(--gradient-primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.125rem;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .brand-text-container {
            flex: 1;
            transition: opacity 0.3s ease;
        }

        .sidebar.collapsed .brand-text-container {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .brand-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--sidebar-text);
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .brand-subtitle {
            font-size: 0.75rem;
            color: var(--sidebar-text-light);
            font-weight: 500;
            margin-top: 0.25rem;
        }

        .sidebar-toggle {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: var(--sidebar-hover);
            border: 1px solid var(--sidebar-border);
            color: var(--sidebar-text-light);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: absolute;
            right: 0;
        }

        .sidebar-toggle:hover {
            background: var(--sidebar-active);
            color: white;
        }

        .sidebar-nav {
            padding: 1rem 0;
            height: calc(100vh - 140px);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--sidebar-text-light) transparent;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: var(--sidebar-text-light);
            border-radius: 10px;
        }

        .nav-section {
            margin-bottom: 1.5rem;
            padding: 0 1.25rem;
        }

        .nav-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--sidebar-text-light);
            font-weight: 600;
            margin-bottom: 0.75rem;
            padding-left: 0.5rem;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed .nav-label span {
            display: none;
        }

        .sidebar.collapsed .nav-label::after {
            content: '...';
            color: var(--sidebar-text-light);
        }

        .nav-item {
            margin-bottom: 0.25rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
            position: relative;
        }

        .sidebar.collapsed .nav-link {
            padding: 0.75rem;
            justify-content: center;
        }

        .nav-link:hover {
            background: var(--sidebar-hover);
            color: var(--sidebar-active);
        }

        .nav-link.active {
            background: var(--sidebar-hover);
            color: var(--sidebar-active);
            font-weight: 500;
        }

        /* Arrow indicator - ADDED MDI CHEVRON-RIGHT ARROW */
        .nav-link::after {
            content: '\F0142'; /* Material Design Icon code for chevron-right */
            font-family: 'Material Design Icons';
            position: absolute;
            right: 1rem;
            color: var(--sidebar-text-light);
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s ease;
            opacity: 0;
            transform: translateX(-5px);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            opacity: 1;
            transform: translateX(0);
            color: var(--sidebar-active);
        }

        .sidebar.collapsed .nav-link::after {
            display: none;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            background: var(--sidebar-active);
            border-radius: 0 2px 2px 0;
        }

        .sidebar.collapsed .nav-link.active::before {
            width: 2px;
            height: 16px;
        }

        .nav-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
            color: inherit;
            flex-shrink: 0;
            transition: color 0.2s ease;
        }

        .nav-link:hover .nav-icon {
            color: var(--sidebar-active);
        }

        .nav-avatar {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--sidebar-border);
        }

        .nav-avatar-fallback {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-text {
            flex: 1;
            font-size: 0.875rem;
            font-weight: 500;
            transition: opacity 0.3s ease;
            color: inherit;
        }

        .sidebar.collapsed .nav-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .nav-badge {
            padding: 0.125rem 0.5rem;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            font-size: 0.6875rem;
            font-weight: 600;
            border-radius: 10px;
            min-width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.3s ease;
            position: absolute;
            right: 2.5rem;
        }

        .sidebar.collapsed .nav-badge {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--sidebar-border);
            background: var(--sidebar-bg);
        }

        .logout-form {
            width: 100%;
        }

        .logout-btn {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--sidebar-hover);
            color: var(--sidebar-text);
            border: 1px solid var(--sidebar-border);
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .sidebar.collapsed .logout-btn {
            padding: 0.75rem;
            justify-content: center;
        }

        .logout-btn:hover {
            background: var(--sidebar-active);
            color: white;
            border-color: var(--sidebar-active);
        }

        .sidebar.collapsed .logout-btn span {
            display: none;
        }

        /* ==========================================================================
           DATABASE TABLES SECTION - PREMIUM STYLE
           ========================================================================== */
        .database-section {
            padding: 1.5rem;
        }

        .table-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1rem;
        }

        .table-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            transition: all var(--transition-base);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .table-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 30%, rgba(255, 255, 255, 0.03) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .table-card:hover::before {
            opacity: 1;
        }

        .table-card:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-8px);
            border-color: rgba(102, 126, 234, 0.4);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .table-card.verification {
            border-left: 4px solid #ffb347;
            background: linear-gradient(90deg, rgba(255, 179, 71, 0.1), rgba(255, 179, 71, 0.05));
            animation: pulseGlow 2s ease-in-out infinite;
        }

        .table-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .table-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .table-card.verification .table-icon {
            background: linear-gradient(135deg, #ffb347 0%, #ffcc33 100%);
            box-shadow: 0 8px 25px rgba(255, 179, 71, 0.3);
        }

        .table-card.products .table-icon {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            box-shadow: 0 8px 25px rgba(67, 233, 123, 0.3);
        }

        .table-card.shipments .table-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            box-shadow: 0 8px 25px rgba(79, 172, 254, 0.3);
        }

        .table-card.payments .table-icon {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            box-shadow: 0 8px 25px rgba(250, 112, 154, 0.3);
        }

        .table-title {
            flex: 1;
        }

        .table-name {
            font-weight: 600;
            color: white;
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .table-count {
            font-size: 1.75rem;
            font-weight: 800;
            color: white;
            line-height: 1;
        }

        .table-arrow {
            color: rgba(255, 255, 255, 0.5);
            font-size: 1rem;
            transition: transform var(--transition-base);
        }

        .table-card:hover .table-arrow {
            transform: translateX(5px);
            color: white;
        }

        .table-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.7);
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table-pending {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
        }

        .badge-pulse {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #000;
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 700;
            animation: pulse 2s infinite;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        /* ==========================================================================
           SETTINGS SECTION - PREMIUM DESIGN
           ========================================================================== */
        .settings-card {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15));
            border: 1px solid rgba(102, 126, 234, 0.2);
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            margin: 1.5rem 0;
            cursor: pointer;
            transition: all var(--transition-base);
            position: relative;
            overflow: hidden;
        }

        .settings-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.2), rgba(118, 75, 162, 0.2));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .settings-card:hover::before {
            opacity: 1;
        }

        .settings-card:hover {
            transform: translateX(10px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
            border-color: var(--primary-400);
        }

        .settings-content {
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }

        .settings-icon {
            width: 56px;
            height: 56px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            transition: all var(--transition-base);
        }

        .settings-card:hover .settings-icon {
            background: rgba(255, 255, 255, 0.25);
            transform: rotate(15deg) scale(1.1);
        }

        .settings-text {
            flex: 1;
        }

        .settings-title {
            font-weight: 600;
            color: white;
            font-size: 1.125rem;
            margin-bottom: 0.25rem;
        }

        .settings-subtitle {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .settings-arrow {
            color: rgba(255, 255, 255, 0.5);
            font-size: 1.25rem;
            transition: all var(--transition-base);
        }

        .settings-card:hover .settings-arrow {
            transform: translateX(5px) rotate(90deg);
            color: white;
        }

        /* ==========================================================================
           MAIN WRAPPER
           ========================================================================== */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
            position: relative;
        }

        /* ==========================================================================
           HEADER - PREMIUM DESIGN
           ========================================================================== */
        .header {
            height: var(--header-height);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--header-bg);
            backdrop-filter: blur(20px);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid var(--border-color);
            transition: background 0.3s ease, border-color 0.3s ease;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .mobile-menu-btn {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-base);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .mobile-menu-btn:hover {
            transform: rotate(90deg) scale(1.1);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Theme Toggle */
        .theme-toggle {
            width: 56px;
            height: 56px;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-base);
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .theme-toggle::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .theme-toggle:hover::before {
            opacity: 1;
        }

        .theme-toggle:hover {
            transform: rotate(30deg) scale(1.1);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        }

        .theme-toggle i {
            font-size: 1.5rem;
            position: relative;
            z-index: 1;
        }

        /* User Profile */
        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem;
            border-radius: var(--radius-lg);
            transition: all var(--transition-base);
            cursor: pointer;
        }

        .user-profile:hover {
            background: rgba(0, 0, 0, 0.05);
        }

        body[data-theme="dark"] .user-profile:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            transition: all var(--transition-base);
        }

        .user-profile:hover .user-avatar {
            transform: scale(1.1) rotate(10deg);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: inherit;
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.875rem;
            color: rgba(0, 0, 0, 0.6);
        }

        body[data-theme="dark"] .user-role {
            color: rgba(255, 255, 255, 0.6);
        }

        /* ==========================================================================
           CONTENT AREA
           ========================================================================== */
        .content-wrapper {
            padding: 2rem;
            min-height: calc(100vh - var(--header-height));
        }

        /* ==========================================================================
           FLASH MESSAGES - PREMIUM DESIGN
           ========================================================================== */
        .flash-container {
            position: fixed;
            top: 100px;
            right: 2rem;
            z-index: 1050;
            max-width: 400px;
            width: 100%;
        }

        .flash-message {
            background: white;
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            margin-bottom: 1rem;
            animation: slideInRight 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: var(--shadow-2xl);
            border-left: 4px solid;
            position: relative;
            overflow: hidden;
        }

        body[data-theme="dark"] .flash-message {
            background: rgba(30, 30, 46, 0.95);
        }

        .flash-message::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: inherit;
            filter: brightness(1.2);
        }

        .flash-message.success {
            border-left-color: #10b981;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));
        }

        .flash-message.error {
            border-left-color: #ef4444;
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
        }

        .flash-message.warning {
            border-left-color: #f59e0b;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(245, 158, 11, 0.05));
        }

        .flash-content {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .flash-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .flash-message.success .flash-icon {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .flash-message.error .flash-icon {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .flash-message.warning .flash-icon {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .flash-text {
            flex: 1;
        }

        .flash-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: inherit;
        }

        .flash-dismiss {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: transparent;
            border: none;
            color: inherit;
            opacity: 0.5;
            cursor: pointer;
            transition: opacity var(--transition-fast);
            padding: 0.25rem;
        }

        .flash-dismiss:hover {
            opacity: 1;
        }

        /* ==========================================================================
           SEATING DASHBOARD - ULTRA PREMIUM
           ========================================================================== */
        .seating-dashboard {
            display: none;
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .seating-dashboard.active {
            display: block;
        }

        .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid rgba(0, 0, 0, 0.08);
            position: relative;
        }

        body[data-theme="dark"] .dashboard-header {
            border-bottom: 2px solid rgba(255, 255, 255, 0.08);
        }

        .dashboard-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 120px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        .dashboard-title {
            font-size: 2.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .dashboard-title i {
            font-size: 3rem;
        }

        .dashboard-actions {
            display: flex;
            gap: 1rem;
        }

        .back-btn {
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            color: white;
            border: none;
            border-radius: var(--radius-xl);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all var(--transition-base);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .back-btn:hover {
            transform: translateY(-3px) translateX(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        /* Settings Grid - Updated for Bootstrap Cards */
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        /* Bootstrap Card Styles */
        .settings-grid .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            overflow: hidden;
            cursor: pointer;
            min-height: 200px;
            display: flex;
            flex-direction: column;
        }

        .settings-grid .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2) !important;
        }

        .settings-grid .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            color: white;
        }

        /* Setting Card */
        .setting-card {
            background: var(--card-bg);
            border-radius: var(--radius-2xl);
            padding: 2.5rem;
            transition: all var(--transition-base);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--border-color);
        }

        .setting-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .setting-card:hover::before {
            transform: scaleX(1);
        }

        .setting-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-2xl);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .card-icon {
            width: 80px;
            height: 80px;
            border-radius: var(--radius-xl);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .card-icon::before {
            content: '';
            position: absolute;
            inset: 0;
            background: inherit;
            opacity: 0.9;
        }

        .setting-card.users .card-icon {
            background: var(--gradient-primary);
        }

        .setting-card.categories .card-icon {
            background: var(--gradient-success);
        }

        .setting-card.tags .card-icon {
            background: var(--gradient-info);
        }

        .setting-card.product-tags .card-icon {
            background: var(--gradient-warning);
        }

        .card-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: inherit;
            line-height: 1.2;
        }

        .card-description {
            color: #6b7280;
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 2rem;
            flex-grow: 1;
        }

        body[data-theme="dark"] .card-description {
            color: #a0aec0;
        }

        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
            margin-top: auto;
        }

        .card-stats {
            font-size: 2.25rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-action {
            padding: 0.875rem 1.75rem;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            color: white;
            border-radius: var(--radius-lg);
            font-weight: 600;
            text-decoration: none;
            transition: all var(--transition-base);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .card-action:hover {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-800));
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* ==========================================================================
           CARD ANIMATIONS
           ========================================================================== */
        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .settings-grid .card {
            animation: cardEntrance 0.5s ease-out;
            animation-fill-mode: both;
        }

        /* Stagger the card animations */
        .settings-grid .card:nth-child(1) { animation-delay: 0.1s; }
        .settings-grid .card:nth-child(2) { animation-delay: 0.2s; }
        .settings-grid .card:nth-child(3) { animation-delay: 0.3s; }
        .settings-grid .card:nth-child(4) { animation-delay: 0.4s; }
        .settings-grid .card:nth-child(5) { animation-delay: 0.5s; }
        .settings-grid .card:nth-child(6) { animation-delay: 0.6s; }

        /* ==========================================================================
           MOBILE OVERLAY
           ========================================================================== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px);
            z-index: 1050;
            animation: fadeIn 0.3s ease;
        }

        /* ==========================================================================
           ANIMATIONS
           ========================================================================== */
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }
            100% {
                background-position: 200% 0;
            }
        }

        @keyframes textShimmer {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        @keyframes pulseGlow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(255, 179, 71, 0.1);
            }
            50% {
                box-shadow: 0 0 40px rgba(255, 179, 71, 0.3);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* ==========================================================================
           RESPONSIVE DESIGN
           ========================================================================== */
        @media (max-width: 1200px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
                box-shadow: 20px 0 60px rgba(0, 0, 0, 0.3);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: flex;
            }
        }

        @media (max-width: 992px) {
            .settings-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .content-wrapper {
                padding: 1.5rem;
            }

            .header {
                padding: 0 1.5rem;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
            }

            .dashboard-title {
                font-size: 2rem;
            }

            .settings-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .flash-container {
                right: 1rem;
                left: 1rem;
                max-width: none;
            }
        }

        @media (max-width: 480px) {
            .content-wrapper {
                padding: 1rem;
            }

            .header {
                padding: 0 1rem;
            }

            .dashboard-title {
                font-size: 1.75rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .header-actions {
                gap: 0.75rem;
            }

            .theme-toggle,
            .mobile-menu-btn {
                width: 44px;
                height: 44px;
            }

            .settings-grid .card {
                min-height: 180px;
            }
        }

        /* ==========================================================================
           CUSTOM SCROLLBAR
           ========================================================================== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-800));
        }
    </style>
</head>

<body>
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <!-- Header -->
        <div class="sidebar-header">
            <div class="brand">
                <div class="brand-logo">
                    <i class="mdi mdi-store"></i>
                </div>
                <div class="brand-text-container">
                    <div class="brand-text">Ethio Shop</div>
                    <div class="brand-subtitle">Admin Panel</div>
                </div>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="mdi mdi-chevron-left"></i>
                </button>
            </div>
        </div>

        <!-- Navigation -->
        <div class="sidebar-nav">
            <!-- Main Navigation -->
            <div class="nav-section">
                <div class="nav-label">
                    <span>MAIN</span>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" onclick="showDashboard()">
                        <span class="nav-icon">
                            <i class="mdi mdi-view-dashboard"></i>
                        </span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- Database Tables -->
            <div class="nav-section">
                <div class="nav-label">

                </div>

                <div class="nav-item">
                    <a href="{{ route('admin.verification-requests.index') }}" class="nav-link {{ request()->routeIs('admin.verification-requests.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="mdi mdi-clipboard-check"></i>
                        </span>
                        <span class="nav-text">Verification</span>
                        @if(($pendingVerificationCount ?? 0) > 0)
                        <span class="nav-badge">{{ $pendingVerificationCount }}</span>
                        @endif
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="mdi mdi-package-variant"></i>
                        </span>
                        <span class="nav-text">Products</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('admin.shipments.index') }}" class="nav-link {{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="mdi mdi-truck-fast"></i>
                        </span>
                        <span class="nav-text">Shipments</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <i class="mdi mdi-credit-card"></i>
                        </span>
                        <span class="nav-text">Payments</span>
                    </a>
                </div>
            </div>

            <!-- Settings -->
            <div class="nav-section">
                <div class="nav-label">

                </div>

                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSeatingDashboard(); return false;">
                        <span class="nav-icon">
                            <i class="mdi mdi-cog"></i>
                        </span>
                        <span class="nav-text">Settings</span>
                    </a>
                </div>

                <!-- Profile Section -->
                <div class="nav-item">
                    <a href="{{ route('admin.profile') }}" class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <span class="nav-icon">
                            @php
                                $admin = auth('admin')->user();
                                $avatarUrl = null;
                                if ($admin && $admin->avatar) {
                                    if (Storage::disk('public')->exists($admin->avatar)) {
                                        $avatarUrl = asset('storage/' . $admin->avatar);
                                    }
                                }
                            @endphp

                            @if($avatarUrl)
                                <img src="{{ $avatarUrl }}"
                                     alt="{{ $admin->name ?? 'Admin' }}"
                                     class="nav-avatar">
                            @else
                                <div class="nav-avatar-fallback">
                                    {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                                </div>
                            @endif
                        </span>
                        <span class="nav-text">My Profile</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="sidebar-footer">
            @auth('admin')
            <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="mdi mdi-logout"></i>
                    <span>Logout</span>
                </button>
            </form>
            @else
            <a href="{{ route('admin.login') }}" class="logout-btn">
                <i class="mdi mdi-login"></i>
                <span>Login</span>
            </a>
            @endauth
        </div>
    </aside>

    <!-- Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">
        <!-- HEADER -->
        <header class="header glass">
            <div class="header-left">
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="mdi mdi-menu"></i>
                </button>
                <h1 class="page-title" id="pageTitle">@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="header-right">
                <div class="header-actions">
                    <!-- Theme Toggle -->
                    <button class="theme-toggle" id="darkModeBtn" title="Toggle Theme">
                        <i class="mdi mdi-weather-night"></i>
                    </button>

                    <!-- User Profile -->
@auth('admin')
@php
    $admin = auth('admin')->user();
    $avatarUrl = null;

    // Check if avatar exists and get correct URL
    if ($admin->avatar) {
        // First check storage
        if (Storage::disk('public')->exists($admin->avatar)) {
            $avatarUrl = asset('storage/' . $admin->avatar);
        }
        // Check if it's a full URL
        elseif (filter_var($admin->avatar, FILTER_VALIDATE_URL)) {
            $avatarUrl = $admin->avatar;
        }
        // Check public storage
        elseif (file_exists(public_path('storage/' . $admin->avatar))) {
            $avatarUrl = asset('storage/' . $admin->avatar);
        }
    }
@endphp

<div class="user-profile" onclick="window.location.href='{{ route('admin.profile') }}'" style="cursor: pointer;">
    @php
        // Determine avatar URL
        $avatarUrl = null;
        if ($admin->avatar) {
            if (Storage::disk('public')->exists($admin->avatar)) {
                $avatarUrl = asset('storage/' . $admin->avatar);
            } elseif (filter_var($admin->avatar, FILTER_VALIDATE_URL)) {
                $avatarUrl = $admin->avatar;
            }
        }
    @endphp

    <div class="user-avatar-wrapper" style="position: relative; width: 50px; height: 50px;">
        @if($avatarUrl)
            <img src="{{ $avatarUrl }}"
                 alt="{{ $admin->name }}"
                 class="rounded-circle user-avatar"
                 style="width: 100%; height: 100%; object-fit: cover; border: 2px solid rgba(255,255,255,0.2);">
        @else
            <div class="avatar-fallback rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 100%; height: 100%; background: var(--gradient-primary); color: white; font-weight: bold; font-size: 1rem;">
                {{ strtoupper(substr($admin->name, 0, 1)) }}
            </div>
        @endif
    </div>

    <div class="user-info d-none d-md-block ms-2">
        <div class="user-name fw-semibold">{{ $admin->name ?? 'Administrator' }}</div>
        <div class="user-role text-muted" style="font-size: 0.85rem;">{{ ucfirst($admin->role) }}</div>
    </div>
</div>

@endauth
                </div>
            </div>
        </header>

        <!-- FLASH MESSAGES -->
        <div class="flash-container">
            @if(session('success'))
            <div class="flash-message success" data-auto-dismiss="5000">
                <button class="flash-dismiss" onclick="this.parentElement.remove()">
                    <i class="mdi mdi-close"></i>
                </button>
                <div class="flash-content">
                    <div class="flash-icon">
                        <i class="mdi mdi-check-circle"></i>
                    </div>
                    <div class="flash-text">
                        <div class="flash-title">Success</div>
                        <div>{{ session('success') }}</div>
                    </div>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="flash-message error" data-auto-dismiss="5000">
                <button class="flash-dismiss" onclick="this.parentElement.remove()">
                    <i class="mdi mdi-close"></i>
                </button>
                <div class="flash-content">
                    <div class="flash-icon">
                        <i class="mdi mdi-alert-circle"></i>
                    </div>
                    <div class="flash-text">
                        <div class="flash-title">Error</div>
                        <div>{{ session('error') }}</div>
                    </div>
                </div>
            </div>
            @endif

            @if(session('warning'))
            <div class="flash-message warning" data-auto-dismiss="5000">
                <button class="flash-dismiss" onclick="this.parentElement.remove()">
                    <i class="mdi mdi-close"></i>
                </button>
                <div class="flash-content">
                    <div class="flash-icon">
                        <i class="mdi mdi-alert"></i>
                    </div>
                    <div class="flash-text">
                        <div class="flash-title">Warning</div>
                        <div>{{ session('warning') }}</div>
                    </div>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="flash-message error" data-auto-dismiss="8000">
                <button class="flash-dismiss" onclick="this.parentElement.remove()">
                    <i class="mdi mdi-close"></i>
                </button>
                <div class="flash-content">
                    <div class="flash-icon">
                        <i class="mdi mdi-alert-circle-outline"></i>
                    </div>
                    <div class="flash-text">
                        <div class="flash-title">Validation Error</div>
                        <div>Please check the form for errors</div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- CONTENT -->
        <div class="content-wrapper">
            <!-- Seating Dashboard -->
            <div class="seating-dashboard" id="seatingDashboard">
                <div class="dashboard-header">
                    <h2 class="dashboard-title">
                        <i class="mdi mdi-cog"></i>
                        Settings Management
                    </h2>
                    <div class="dashboard-actions">
                        <button class="back-btn" onclick="showDashboard()">
                            <i class="mdi mdi-arrow-left"></i>
                            Back to Dashboard
                        </button>
                    </div>
                </div>

                <div class="settings-grid">
                    <!-- Users Card -->
                    <div class="card border-0 shadow-lg hover-lift mb-4"
                         onclick="window.location.href='{{ route('admin.users.index') }}'"
                         style="cursor: pointer; border-radius: 16px; overflow: hidden; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-white bg-opacity-20 rounded-circle p-3 me-3">
                                    <i class="mdi mdi-account-group text-white fs-2"></i>
                                </div>
                                <div>
                                    <h5 class="card-title text-white mb-0">Users</h5>
                                    <small class="text-white-50">Manage all users</small>
                                </div>
                            </div>
                            <p class="text-white mb-3 opacity-75" style="font-size: 0.9rem;">
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-white text-dark px-3 py-2 fw-bold" style="border-radius: 20px;">
                                    {{ $usersCount ?? 0 }} Active
                                </span>
                                <span class="text-white">
                                    <i class="mdi mdi-arrow-right fs-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Categories Card -->
                    <div class="card border-0 shadow-lg hover-lift mb-4"
                         onclick="window.location.href='{{ route('admin.categories.index') }}'"
                         style="cursor: pointer; border-radius: 16px; overflow: hidden; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-white bg-opacity-20 rounded-circle p-3 me-3">
                                    <i class="mdi mdi-folder-multiple text-white fs-2"></i>
                                </div>
                                <div>
                                    <h5 class="card-title text-white mb-0">Categories</h5>
                                    <small class="text-white-50">Organize products</small>
                                </div>
                            </div>
                            <p class="text-white mb-3 opacity-75" style="font-size: 0.9rem;">
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-white text-dark px-3 py-2 fw-bold" style="border-radius: 20px;">
                                    {{ \App\Models\Category::count() }} Total
                                </span>
                                <span class="text-white">
                                    <i class="mdi mdi-arrow-right fs-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Tags Card -->
                    <div class="card border-0 shadow-lg hover-lift mb-4"
                         onclick="window.location.href='{{ route('admin.tags.index') }}'"
                         style="cursor: pointer; border-radius: 16px; overflow: hidden; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-white bg-opacity-20 rounded-circle p-3 me-3">
                                    <i class="mdi mdi-tag-multiple text-white fs-2"></i>
                                </div>
                                <div>
                                    <h5 class="card-title text-white mb-0">Tags</h5>
                                    <small class="text-white-50">Label & organize</small>
                                </div>
                            </div>
                            <p class="text-white mb-3 opacity-75" style="font-size: 0.9rem;">
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-white text-dark px-3 py-2 fw-bold" style="border-radius: 20px;">
                                    {{ $tagsCount ?? 0 }} Tags
                                </span>
                                <span class="text-white">
                                    <i class="mdi mdi-arrow-right fs-4"></i>
                                </span>
                            </div>
                        </div>
                    </div>







                </div>
            </div>

            <!-- Main Dashboard -->
            <div id="mainDashboard">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ==========================================================================
        // THEME MANAGEMENT (FIXED - WORKS ACROSS ALL PAGES)
        // ==========================================================================
        const darkModeBtn = document.getElementById('darkModeBtn');
        const html = document.documentElement;

        // Initialize theme from localStorage or system preference
        function initTheme() {
            // Check if theme is saved in localStorage
            const savedTheme = localStorage.getItem('theme');

            // If no saved theme, check system preference
            let theme;
            if (savedTheme) {
                theme = savedTheme;
            } else {
                // Check system preference
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                theme = prefersDark ? 'dark' : 'light';
            }

            // Apply the theme
            html.setAttribute('data-theme', theme);
            updateThemeIcon();
        }

        // Update theme icon based on current theme
        function updateThemeIcon() {
            if (!darkModeBtn) return;

            const theme = html.getAttribute('data-theme');
            const icon = darkModeBtn.querySelector('i');

            if (theme === 'dark') {
                icon.className = 'mdi mdi-weather-sunny';
                darkModeBtn.title = 'Switch to Light Mode';
            } else {
                icon.className = 'mdi mdi-weather-night';
                darkModeBtn.title = 'Switch to Dark Mode';
            }
        }

        // Theme toggle handler
        if (darkModeBtn) {
            darkModeBtn.addEventListener('click', () => {
                const theme = html.getAttribute('data-theme');
                const newTheme = theme === 'light' ? 'dark' : 'light';

                // Update HTML attribute
                html.setAttribute('data-theme', newTheme);

                // Save to localStorage for persistence
                localStorage.setItem('theme', newTheme);

                // Update icon
                updateThemeIcon();

                // Animation
                darkModeBtn.style.transform = 'rotate(180deg) scale(0.8)';
                setTimeout(() => {
                    darkModeBtn.style.transform = 'rotate(0) scale(1.2)';
                    setTimeout(() => {
                        darkModeBtn.style.transform = '';
                    }, 200);
                }, 200);
            });
        }

        // Initialize theme when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initTheme();

            // Listen for theme changes from system (only if user hasn't set preference)
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                if (!localStorage.getItem('theme')) { // Only if user hasn't set preference
                    const newTheme = e.matches ? 'dark' : 'light';
                    html.setAttribute('data-theme', newTheme);
                    updateThemeIcon();
                }
            });
        });

        // ==========================================================================
        // SIDEBAR TOGGLE FUNCTIONALITY
        // ==========================================================================
        const sidebar = document.querySelector('.sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const mainWrapper = document.querySelector('.main-wrapper');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                sidebar.classList.toggle('collapsed');

                // Update main wrapper margin
                if (sidebar.classList.contains('collapsed')) {
                    mainWrapper.style.marginLeft = '70px';
                } else {
                    mainWrapper.style.marginLeft = '260px';
                }

                // Update toggle icon
                const icon = this.querySelector('i');
                if (sidebar.classList.contains('collapsed')) {
                    icon.className = 'mdi mdi-chevron-right';
                } else {
                    icon.className = 'mdi mdi-chevron-left';
                }
            });
        }

        // ==========================================================================
        // MOBILE MENU
        // ==========================================================================
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                sidebar.classList.add('active');
                sidebarOverlay.style.display = 'block';
                document.body.style.overflow = 'hidden';
            });

            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                sidebarOverlay.style.display = 'none';
                document.body.style.overflow = '';
            });

            // Close sidebar when clicking links
            document.querySelectorAll('.nav-link, .settings-card, .table-card, .logout-btn').forEach(element => {
                element.addEventListener('click', () => {
                    if (window.innerWidth <= 1200) {
                        sidebar.classList.remove('active');
                        sidebarOverlay.style.display = 'none';
                        document.body.style.overflow = '';
                    }
                });
            });
        }

        // ==========================================================================
        // DASHBOARD FUNCTIONALITY
        // ==========================================================================
        const seatingDashboard = document.getElementById('seatingDashboard');
        const mainDashboard = document.getElementById('mainDashboard');
        const pageTitle = document.getElementById('pageTitle');

        function showSeatingDashboard() {
            seatingDashboard.classList.add('active');
            mainDashboard.style.display = 'none';
            pageTitle.textContent = 'Settings Management';

            if (window.innerWidth <= 1200) {
                sidebar.classList.remove('active');
                sidebarOverlay.style.display = 'none';
                document.body.style.overflow = '';
            }
        }

        function showDashboard() {
            seatingDashboard.classList.remove('active');
            mainDashboard.style.display = 'block';
            pageTitle.textContent = '@yield('page-title', 'Dashboard')';
        }

        // ==========================================================================
        // FLASH MESSAGES AUTO-DISMISS
        // ==========================================================================
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-dismiss flash messages
            document.querySelectorAll('.flash-message[data-auto-dismiss]').forEach(msg => {
                const duration = parseInt(msg.getAttribute('data-auto-dismiss'));
                setTimeout(() => {
                    msg.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    msg.style.opacity = '0';
                    msg.style.transform = 'translateX(30px)';
                    setTimeout(() => msg.remove(), 500);
                }, duration);
            });

            // Highlight verification requests
            const pendingCount = {{ $pendingVerificationCount ?? 0 }};
            if (pendingCount > 0) {
                const verificationNav = document.querySelector('.nav-link[href*="verification"]');
                if (verificationNav) {
                    // Add attention animation
                    setInterval(() => {
                        verificationNav.style.transform = 'translateX(5px)';
                        setTimeout(() => {
                            verificationNav.style.transform = '';
                        }, 300);
                    }, 2000);
                }
            }

            // Add ripple effects to interactive elements
            document.querySelectorAll('.table-card, .settings-card, .setting-card, .logout-btn, .back-btn, .theme-toggle, .mobile-menu-btn, .settings-grid .card').forEach(element => {
                element.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;

                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.4);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        width: ${size}px;
                        height: ${size}px;
                        top: ${y}px;
                        left: ${x}px;
                        pointer-events: none;
                        z-index: 1;
                    `;

                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);

                    setTimeout(() => ripple.remove(), 600);
                });
            });

            // Add hover 3D effect to cards
            document.querySelectorAll('.setting-card').forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;

                    const rotateY = (x - centerX) / 20;
                    const rotateX = (centerY - y) / 20;

                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-10px)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(-10px)';
                });
            });
        });

        // Add ripple animation to CSS
        const rippleStyle = document.createElement('style');
        rippleStyle.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(rippleStyle);

        // ==========================================================================
        // WINDOW RESIZE HANDLER
        // ==========================================================================
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1200) {
                sidebar.classList.remove('active');
                sidebarOverlay.style.display = 'none';
                document.body.style.overflow = '';
            }
        });

        // ==========================================================================
        // KEYBOARD SHORTCUTS
        // ==========================================================================
        // KEYBOARD SHORTCUTS
        document.addEventListener('keydown', function(e) {
            // Check if user is typing in a form field
            const activeElement = document.activeElement;
            const isTyping = activeElement.tagName === 'INPUT' ||
                            activeElement.tagName === 'TEXTAREA' ||
                            activeElement.tagName === 'SELECT' ||
                            activeElement.isContentEditable;

            // Don't trigger shortcuts when typing in form fields
            if (isTyping) {
                return;
            }

            // Ctrl/Cmd + D to toggle dark mode
            if ((e.ctrlKey || e.metaKey) && e.key === 'd') {
                e.preventDefault();
                if (darkModeBtn) darkModeBtn.click();
            }

            // Escape to close sidebar
            if (e.key === 'Escape' && window.innerWidth <= 1200) {
                sidebar.classList.remove('active');
                sidebarOverlay.style.display = 'none';
                document.body.style.overflow = '';
            }

            // S key to go to settings (only when not typing)
            if (e.key === 's' && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                showSeatingDashboard();
            }

            // D key to go to dashboard (only when not typing)
            if (e.key === 'd' && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                showDashboard();
            }
            // U key for Users (disabled when typing)
            if (e.key === 'u' && !e.ctrlKey && !e.metaKey) {
                if (!isTyping) {
                    e.preventDefault();
                    window.location.href = '{{ route("admin.users.index") }}';
                }
            }

            // P key for Products (disabled when typing)
            if (e.key === 'p' && !e.ctrlKey && !e.metaKey) {
                if (!isTyping) {
                    e.preventDefault();
                    window.location.href = '{{ route("admin.products.index") }}';
                }
            }

            // V key for Verification (disabled when typing)
            if (e.key === 'v' && !e.ctrlKey && !e.metaKey) {
                if (!isTyping) {
                    e.preventDefault();
                    window.location.href = '{{ route("admin.verification-requests.index") }}';
                }
            }

        });

        // ==========================================================================
        // DEBUG THEME FUNCTION (Can be removed in production)
        // ==========================================================================
        function debugTheme() {
            console.log('=== THEME DEBUG ===');
            console.log('HTML data-theme:', html.getAttribute('data-theme'));
            console.log('LocalStorage theme:', localStorage.getItem('theme'));
            console.log('System prefers dark:', window.matchMedia('(prefers-color-scheme: dark)').matches);
            console.log('Theme button exists:', !!darkModeBtn);
            console.log('Current theme icon:', darkModeBtn ? darkModeBtn.querySelector('i').className : 'N/A');
            console.log('===================');
        }

        // Uncomment to debug theme issues
        // debugTheme();
    </script>

    @yield('scripts')
</body>
</html>
