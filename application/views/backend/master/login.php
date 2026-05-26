<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Secure Admin Portal - Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "error-container": "#93000a",
                      "surface-variant": "#2d3449",
                      "on-tertiary": "#1000a9",
                      "on-secondary-fixed-variant": "#005236",
                      "on-primary-container": "#00285d",
                      "inverse-surface": "#dae2fd",
                      "on-surface-variant": "#c2c6d6",
                      "outline": "#8c909f",
                      "surface-container-low": "#131b2e",
                      "on-tertiary-fixed": "#07006c",
                      "primary-fixed": "#d8e2ff",
                      "on-background": "#dae2fd",
                      "on-primary-fixed-variant": "#004395",
                      "surface-container-high": "#222a3d",
                      "surface-container-lowest": "#060e20",
                      "on-secondary-container": "#00311f",
                      "secondary-fixed-dim": "#4edea3",
                      "on-primary-fixed": "#001a42",
                      "secondary": "#4edea3",
                      "on-error": "#690005",
                      "surface": "#0b1326",
                      "on-primary": "#002e6a",
                      "secondary-fixed": "#6ffbbe",
                      "surface-bright": "#31394d",
                      "on-tertiary-container": "#0d0096",
                      "on-surface": "#dae2fd",
                      "surface-container": "#171f33",
                      "outline-variant": "#424754",
                      "inverse-on-surface": "#283044",
                      "tertiary-fixed": "#e1e0ff",
                      "inverse-primary": "#005ac2",
                      "primary-container": "#4d8eff",
                      "primary": "#adc6ff",
                      "on-error-container": "#ffdad6",
                      "primary-fixed-dim": "#adc6ff",
                      "secondary-container": "#00a572",
                      "on-secondary": "#003824",
                      "background": "#0b1326",
                      "surface-tint": "#adc6ff",
                      "surface-container-highest": "#2d3449",
                      "tertiary-fixed-dim": "#c0c1ff",
                      "tertiary": "#c0c1ff",
                      "on-secondary-fixed": "#002113",
                      "error": "#ffb4ab",
                      "on-tertiary-fixed-variant": "#2f2ebe",
                      "surface-dim": "#0b1326",
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "stack-md": "1rem",
                      "stack-lg": "2rem",
                      "stack-sm": "0.5rem",
                      "margin-page": "2rem",
                      "container-max": "1200px",
                      "gutter": "1.5rem"
              },
              "fontFamily": {
                      "headline-xl": ["Inter"],
                      "label-sm": ["Inter"],
                      "body-lg": ["Inter"],
                      "body-md": ["Inter"],
                      "headline-lg": ["Inter"],
                      "label-md": ["Inter"],
                      "headline-md": ["Inter"]
              },
              "fontSize": {
                      "headline-xl": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.04em", "fontWeight": "700"}],
                      "label-sm": ["12px", {"lineHeight": "1.2", "letterSpacing": "0.02em", "fontWeight": "500"}],
                      "body-lg": ["18px", {"lineHeight": "1.6", "letterSpacing": "0em", "fontWeight": "400"}],
                      "body-md": ["16px", {"lineHeight": "1.5", "letterSpacing": "0em", "fontWeight": "400"}],
                      "headline-lg": ["32px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "600"}],
                      "label-md": ["14px", {"lineHeight": "1.2", "letterSpacing": "0.05em", "fontWeight": "600"}],
                      "headline-md": ["24px", {"lineHeight": "1.3", "letterSpacing": "-0.01em", "fontWeight": "600"}]
              }
            },
          },
        }
      </script>
<style>
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .security-image-overlay {
            background: linear-gradient(to right, rgba(11, 19, 38, 0.9), transparent);
        }
    </style>
<style>
        body {
          min-height: 100dvh;
        }
    </style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col relative overflow-hidden">
<!-- TopAppBar Shell -->

<main class="grow flex flex-col md:flex-row w-full pt-16">
<!-- Image Side (Hidden on Mobile, Visible on MD+) -->
<div class="hidden md:flex md:w-1/2 relative overflow-hidden">
<img alt="Data Server Infrastructure" class="absolute inset-0 w-full h-full object-cover grayscale brightness-50 contrast-125" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBDrwVYbdx9bMM77rN8hklygJcaVOy4x_y1Peu6KtxJnCalajO2JcMbn6qb6wRQlbPnJex5akixST-opniTtCUxHGRLeusNK0lwh8qh_R6JDqyUKvAijSTjofrrJVpJ59x1Eh51qCEd9nDLCJi0c58itTFPvaYXCXbTvT_39fwJ9m5dNP-97oAFjHrGbmn6kbj6eHqDuTaiG72USOykhxSJEk0wj2NZ-XWxF4LiNEPowtbj8E-ITwxmVEy32K9pWJ9LNSasRBjwgvU"/>
<div class="absolute inset-0 bg-primary/20 mix-blend-overlay"></div>
<div class="absolute inset-0 security-image-overlay"></div>
<div class="relative z-10 flex flex-col justify-center px-12 lg:px-24 max-w-2xl">
<h2 class="text-headline-xl text-white mb-6">Advanced Security Layer Active</h2>
<p class="text-body-lg text-slate-300 opacity-90 leading-relaxed">
                Protected by end-to-end encryption and multi-factor biometric authentication protocols.
            </p>
<div class="mt-12 flex items-center gap-6 opacity-40">
<div class="flex flex-col items-center gap-2">
<span class="material-symbols-outlined text-4xl" data-icon="fingerprint">fingerprint</span>
<span class="text-[10px] font-bold tracking-tighter uppercase">Biometric</span>
</div>
<div class="h-8 w-[1px] bg-white/20"></div>
<div class="flex flex-col items-center gap-2">
<span class="material-symbols-outlined text-4xl" data-icon="vpn_lock">vpn_lock</span>
<span class="text-[10px] font-bold tracking-tighter uppercase">Encrypted</span>
</div>
<div class="h-8 w-[1px] bg-white/20"></div>
<div class="flex flex-col items-center gap-2">
<span class="material-symbols-outlined text-4xl" data-icon="database">database</span>
<span class="text-[10px] font-bold tracking-tighter uppercase">Isolated</span>
</div>
</div>
</div>
</div>
<!-- Login Form Side -->
<div class="w-full md:w-1/2 flex items-center justify-center p-6 md:p-12 relative">
<!-- Background Decoration for form side -->
<div class="absolute inset-0 z-0 md:hidden">
<div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary/10 rounded-full blur-[120px]"></div>
<div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-secondary/10 rounded-full blur-[120px]"></div>
</div>
<div class="max-w-[440px] w-full flex flex-col gap-stack-lg z-10">
<!-- Card Header -->
<div class="space-y-stack-sm text-left">
<h1 class="font-headline-lg text-headline-lg text-on-surface">Edlink Portal</h1>
<p class="font-body-md text-on-surface-variant text-sm opacity-80">Access restricted to authorized personnel only.</p>
</div>
<!-- Login Form -->
<form action="<?php echo base_url(); ?>index.php/master/login" method="post" class="flex flex-col gap-stack-md">
     
<div class="space-y-stack-sm">
<label class="font-label-md text-label-md text-on-surface-variant" for="username">Administrator ID</label>
<div class="relative group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-primary transition-colors" data-icon="person">person</span>
<input class="w-full bg-surface-container-highest/40 border border-outline-variant rounded-lg py-3 pl-12 pr-4 text-on-surface placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all duration-300 form-control"  type="text" name="username"  required />
</div>
</div>
<div class="space-y-stack-sm">
<div class="flex justify-between items-center">
<label class="font-label-md text-label-md text-on-surface-variant" for="password">Security Credentials</label>
<a class="font-label-sm text-label-sm text-primary hover:text-primary-fixed transition-colors" href="#">Forgot Access?</a>
</div>
<div class="relative group">
<span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-primary transition-colors" data-icon="lock">lock</span>
<input class="w-full bg-surface-container-highest/40 border border-outline-variant rounded-lg py-3 pl-12 pr-4 text-on-surface placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all duration-300 form-control "  placeholder="••••••••••••" type="password" name="password"  required />
</div>
</div>
<div class="flex items-center gap-3 py-stack-sm">
<input class="w-4 h-4 rounded border-outline-variant bg-surface-container-highest text-primary focus:ring-primary/20" id="remember" type="checkbox"/>
<label class="font-label-sm text-label-sm text-on-surface-variant" for="remember">Extend session duration (24h)</label>
</div>
<!-- Primary Action -->
<button class="w-full bg-primary-container text-on-primary-container font-label-md py-4 rounded-lg shadow-lg shadow-primary/20 border-t border-white/20 hover:brightness-110 active:scale-[0.98] transition-all duration-150 flex items-center justify-center gap-2" type="submit">
<span class="material-symbols-outlined text-[20px]" data-icon="login">login</span>
                    AUTHORIZE ACCESS
                </button>
</form>
<!-- Decorative Visual Token -->
<div class="pt-stack-md border-t border-white/5 flex items-center justify-between gap-4">
<img alt="Institutional Badge" class="h-6 opacity-40 grayscale contrast-125" data-alt="abstract tech certification logo in monochrome slate with subtle metallic highlights" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBLqJJj4WORFXU3aNdZbwdCCGlmSfKolJT8QpTi-J-veGDaKcEzNKdWqTPM4JaMBdKIE2nqYPwepn-JbD7yeeSbc1Fjri6nIsvuRtRdh6Itn0GdM4ZL8ox3ziDZPPlmgfNlC1tye1Q1MBqp9aLzjCLoTTcb56rayYNwfSSoSD_X4x4gBFes8NWGS_UGTdEEybu74tWmC8V5WAdSqTgV-7Fg1lHcEEw4PNoOriu_REgPzgUJ_hYNKyPcUK9kwYhdUb5p3NkGjAIcUHg"/>
<div class="flex items-center gap-1 text-[10px] text-slate-500 font-label-sm tracking-widest uppercase">
<span class="material-symbols-outlined text-[12px]" data-icon="verified_user">verified_user</span>
                    End-to-End Encryption
                </div>
</div>
</div>
</div>
</main>
<!-- Footer Shell -->
<footer class="w-full flex flex-col items-center gap-2 py-8 text-center bg-transparent z-50">
<div class="flex gap-6 mb-2">
<a class="text-slate-500 hover:text-slate-300 transition-colors text-xs font-inter tracking-normal" href="#">Privacy Policy</a>
<a class="text-slate-500 hover:text-slate-300 transition-colors text-xs font-inter tracking-normal" href="#">Terms of Service</a>
<a class="text-slate-500 hover:text-slate-300 transition-colors text-xs font-inter tracking-normal" href="#">System Status</a>
</div>
<p class="text-xs font-inter tracking-normal text-slate-500 opacity-60">© <?php echo Date('Y') ?> Spotnet Technologies Systems. All rights reserved.</p>
</footer>
</body></html>