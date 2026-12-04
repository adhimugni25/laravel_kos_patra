// assets/js/tailwind-config.js
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            "colors": {
                "error-container": "#ffdad6",
                "surface-container-low": "#f1f4fa",
                "on-tertiary": "#ffffff",
                "error": "#ba1a1a",
                "secondary-fixed-dim": "#6ddd81",
                "on-surface": "#181c20",
                "secondary-container": "#86f898",
                "secondary": "#006e2c",
                "surface-variant": "#dfe3e8",
                "primary-container": "#1a73e8",
                "surface-tint": "#005bc0",
                "surface-container-lowest": "#ffffff",
                "on-secondary-container": "#00722f",
                "surface-container-high": "#e5e8ee",
                "inverse-primary": "#adc7ff",
                "on-tertiary-fixed": "#261a00",
                "tertiary-fixed-dim": "#fbbc09",
                "surface": "#f7f9ff",
                "on-tertiary-fixed-variant": "#5c4300",
                "surface-dim": "#d7dae0",
                "on-background": "#181c20",
                "on-primary-fixed": "#001a41",
                "on-error": "#ffffff",
                "primary-fixed": "#d8e2ff",
                "tertiary-fixed": "#ffdea0",
                "on-primary": "#ffffff",
                "on-secondary": "#ffffff",
                "surface-container-highest": "#dfe3e8",
                "on-primary-container": "#ffffff",
                "on-surface-variant": "#414754",
                "on-secondary-fixed": "#002108",
                "secondary-fixed": "#89fa9b",
                "surface-container": "#ebeef4",
                "surface-bright": "#f7f9ff",
                "outline": "#727785",
                "inverse-on-surface": "#eef1f7",
                "on-tertiary-container": "#ffffff",
                "primary-fixed-dim": "#adc7ff",
                "on-error-container": "#93000a",
                "background": "#f7f9ff",
                "primary": "#005bbf",
                "outline-variant": "#c1c6d6",
                "on-primary-fixed-variant": "#004493",
                "on-secondary-fixed-variant": "#005320",
                "tertiary": "#795900",
                "tertiary-container": "#987000",
                "inverse-surface": "#2d3135"
            },
            "borderRadius": {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "full": "9999px"
            },
            "spacing": {
                "container-max": "1200px",
                "xl": "80px",
                "sm": "12px",
                "md": "24px",
                "xs": "4px",
                "base": "8px",
                "lg": "48px",
                "gutter": "24px"
            },
            "fontFamily": {
                "body-lg": ["Plus Jakarta Sans"],
                "body-md": ["Plus Jakarta Sans"],
                "caption": ["Plus Jakarta Sans"],
                "label-md": ["Plus Jakarta Sans"],
                "h2": ["Plus Jakarta Sans"],
                "h3": ["Plus Jakarta Sans"],
                "h1": ["Plus Jakarta Sans"]
            },
            "fontSize": {
                "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                "label-md": ["14px", {"lineHeight": "1.4", "fontWeight": "600"}],
                "h2": ["32px", {"lineHeight": "1.2", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                "h3": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                "h1": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}]
            }
        }
    }
};