#!/usr/bin/env python3
"""
Generates theme.json (Hollywood, the default) and styles/*.json (the nine style variations)
from one description of the variations.

Every variation has the same colour slugs, a light palette (the WordPress palette) and a dark
palette (settings.custom.dark, swapped in by style.css when <html data-scheme="dark">), two font
families with the generic slugs "heading" and "body" (files bundled in assets/fonts), and a few
details: corner radius, buttons, headings, shadows.

Usage: python3 tools/build-styles.py   (from the theme folder; rerun after editing VARIATIONS)
"""
import json
import os

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SLUGS = ["background", "surface", "foreground", "muted", "primary", "secondary", "accent", "winner", "honor"]
NAMES = ["Background", "Surface", "Foreground", "Muted", "Primary", "Secondary", "Accent", "Winner", "Honor"]
FACES = json.load(open(os.path.join(ROOT, "tools", "fonts.json")))

VARIATIONS = [
    dict(slug="hollywood", title="Hollywood", heading="Playfair Display", body="Inter",
         light=["#FAF7F0", "#F1EBDD", "#141210", "#5E584E", "#141210", "#7A5E14", "#C9A227", "#C9A227", "#9A9CA1"],
         dark=["#0B0A08", "#1A1814", "#F5EFE0", "#A79F8E", "#D4AF37", "#E8D9A8", "#D4AF37", "#E0B84A", "#C0C2C7"],
         radius="0px", button_radius="0px", heading_weight="500", heading_transform="none", heading_spacing="0.01em",
         label_transform="uppercase", label_spacing="0.14em", button_transform="uppercase", button_spacing="0.12em",
         button_weight="600", border="1px", shadow="none"),
    dict(slug="london", title="London", heading="Anton", body="Space Grotesk",
         light=["#FFFFFF", "#F2F2F2", "#0A0A0A", "#555555", "#D1006F", "#2D3BFF", "#E6FF00", "#E6FF00", "#FF5FB0"],
         dark=["#0A0A0A", "#1A1A1A", "#FFFFFF", "#A3A3A3", "#FF2E9A", "#7C88FF", "#E6FF00", "#E6FF00", "#FF2E9A"],
         radius="0px", button_radius="0px", heading_weight="400", heading_transform="uppercase", heading_spacing="0.01em",
         label_transform="uppercase", label_spacing="0.06em", button_transform="uppercase", button_spacing="0.04em",
         button_weight="700", border="3px", shadow="6px 6px 0 var(--wp--preset--color--foreground)"),
    dict(slug="vienna", title="Vienna", heading="DM Serif Display", body="DM Sans",
         light=["#FBF6EC", "#F3E9D6", "#2A1A12", "#6B5A4C", "#6D1A36", "#7A5A2B", "#B08D57", "#B08D57", "#A39E94"],
         dark=["#1A1012", "#271A1D", "#F3EBDD", "#B3A493", "#C9A46A", "#E2C9A0", "#C9A46A", "#D9B36E", "#B9B4AC"],
         radius="4px", button_radius="4px", heading_weight="400", heading_transform="none", heading_spacing="0",
         label_transform="uppercase", label_spacing="0.18em", button_transform="none", button_spacing="0.02em",
         button_weight="600", border="1px", shadow="0 0 0 1px var(--wp--preset--color--accent), 0 0 0 4px var(--wp--preset--color--surface), 0 0 0 5px var(--wp--preset--color--accent)"),
    dict(slug="rome", title="Rome", heading="Cinzel", body="Source Sans 3",
         light=["#F4F1EC", "#E9E4DC", "#2B2B2B", "#66615A", "#A0412B", "#4F5B4A", "#B5523B", "#B39150", "#A3A3A3"],
         dark=["#1E1D1B", "#2A2826", "#EFEAE2", "#A8A196", "#D9775C", "#A9B59E", "#D9775C", "#C9A65E", "#B8B8B8"],
         radius="2px", button_radius="2px", heading_weight="500", heading_transform="none", heading_spacing="0.04em",
         label_transform="uppercase", label_spacing="0.2em", button_transform="uppercase", button_spacing="0.12em",
         button_weight="600", border="1px", shadow="none"),
    dict(slug="berlin", title="Berlin", heading="Archivo", body="IBM Plex Sans",
         light=["#E4E3DF", "#CFCDC7", "#1C1D1F", "#4C4E52", "#963800", "#3E4A55", "#FF6A13", "#F2B705", "#8A9097"],
         dark=["#17181A", "#25272A", "#ECEAE6", "#A2A4A7", "#FF7A2E", "#9FB0BF", "#FF7A2E", "#F2B705", "#9AA1A8"],
         radius="0px", button_radius="0px", heading_weight="800", heading_transform="uppercase", heading_spacing="-0.01em",
         label_transform="uppercase", label_spacing="0.1em", button_transform="uppercase", button_spacing="0.08em",
         button_weight="700", border="3px", shadow="none"),
    dict(slug="venice", title="Venice", heading="Bodoni Moda", body="Karla",
         light=["#FBF7EE", "#F0E4CB", "#073B3A", "#4A6763", "#007167", "#C2452D", "#F4A259", "#D4A017", "#6CC4BA"],
         dark=["#04302E", "#0A403D", "#F6EFE2", "#A3C4BE", "#4FD1C0", "#FF8A6B", "#F4C26B", "#F4C26B", "#8FE0D4"],
         radius="16px", button_radius="999px", heading_weight="500", heading_transform="none", heading_spacing="0",
         label_transform="uppercase", label_spacing="0.16em", button_transform="none", button_spacing="0.01em",
         button_weight="600", border="1px", shadow="0 8px 24px -12px color-mix(in srgb, var(--wp--preset--color--foreground) 35%, transparent)"),
    dict(slug="cannes", title="Cannes", heading="Abril Fatface", body="Lato",
         light=["#FFF6F4", "#FBE2DD", "#3A0A0E", "#7A4A4D", "#B3001B", "#7A0019", "#E63946", "#D4A017", "#E8A0A6"],
         dark=["#1E0508", "#2E0A0F", "#FCEDEE", "#C99BA0", "#FF5A69", "#FF8A94", "#E63946", "#E8B84A", "#F2B8BD"],
         radius="6px", button_radius="6px", heading_weight="400", heading_transform="none", heading_spacing="0.005em",
         label_transform="uppercase", label_spacing="0.14em", button_transform="uppercase", button_spacing="0.1em",
         button_weight="700", border="2px", shadow="none"),
    dict(slug="stockholm", title="Stockholm", heading="EB Garamond", body="Public Sans",
         light=["#F5F8FC", "#E1EAF6", "#0B1F3A", "#4A5D78", "#1D4ED8", "#0B3C8C", "#3B82F6", "#C9A227", "#9DB8E0"],
         dark=["#07142B", "#0E2140", "#EEF3FB", "#9FB2CF", "#6EA8FF", "#A9C8FF", "#3B82F6", "#E2BE5A", "#A9C8FF"],
         radius="4px", button_radius="4px", heading_weight="500", heading_transform="none", heading_spacing="0",
         label_transform="uppercase", label_spacing="0.12em", button_transform="none", button_spacing="0.01em",
         button_weight="600", border="1px", shadow="none"),
    dict(slug="milano", title="Milano", heading="Montserrat", body="Montserrat",
         light=["#FFFFFF", "#FBFAF3", "#005264", "#686868", "#007C8E", "#57B9CD", "#FFBD59", "#FFBD59", "#7BC8D8"],
         dark=["#00303A", "#003F4C", "#F2FAFB", "#A9C3C8", "#57B9CD", "#8FD3E0", "#FFBD59", "#FFBD59", "#8FD3E0"],
         radius="16px", button_radius="999px", heading_weight="800", heading_transform="none", heading_spacing="-0.01em",
         label_transform="uppercase", label_spacing="0.08em", button_transform="none", button_spacing="0",
         button_weight="700", border="1px", shadow="none"),
]


def font_family(slug, name, role):
    """A font family preset with its bundled faces."""
    faces = [f for f in FACES if f["family"] == name]
    stack = "serif" if name in ("Playfair Display", "DM Serif Display", "Cinzel", "Bodoni Moda", "Abril Fatface", "EB Garamond") else "sans-serif"
    return {
        "slug": slug,
        "name": f"{role} ({name})",
        "fontFamily": f"\"{name}\", {stack}",
        "fontFace": [
            {
                "fontFamily": name,
                "fontStyle": f["style"],
                "fontWeight": f["weight"],
                **({"fontStretch": f["stretch"]} if f["stretch"] else {}),
                "fontDisplay": "swap",
                "unicodeRange": f["unicodeRange"],
                "src": [f"file:./assets/fonts/{f['file']}"],
            }
            for f in faces
        ],
    }


def settings(v):
    return {
        "color": {
            "palette": [{"slug": s, "color": c, "name": n} for s, c, n in zip(SLUGS, v["light"], NAMES)],
        },
        "typography": {
            "fontFamilies": [font_family("heading", v["heading"], "Headings"), font_family("body", v["body"], "Body")],
        },
        "custom": {
            "dark": dict(zip(SLUGS, v["dark"])),
            "radius": {"card": v["radius"], "button": v["button_radius"]},
            "border": {"width": v["border"]},
            "shadow": {"card": v["shadow"]},
            "label": {"transform": v["label_transform"], "spacing": v["label_spacing"]},
            # Award logos: always in a white rounded square, in every variation and in dark mode.
            "logo": {"frame": "#FFFFFF", "radius": "22%"},
        },
    }


def styles(v):
    button = {
        "color": {"background": "var(--wp--preset--color--primary)", "text": "var(--wp--preset--color--background)"},
        "border": {"radius": v["button_radius"], "width": v["border"], "style": "solid", "color": "var(--wp--preset--color--primary)"},
        "typography": {
            "fontFamily": "var(--wp--preset--font-family--body)",
            "fontWeight": v["button_weight"],
            "textTransform": v["button_transform"],
            "letterSpacing": v["button_spacing"],
            "fontSize": "var(--wp--preset--font-size--small)",
        },
        "spacing": {"padding": {"top": "0.8em", "bottom": "0.8em", "left": "1.6em", "right": "1.6em"}},
        ":hover": {"color": {"background": "var(--wp--preset--color--foreground)", "text": "var(--wp--preset--color--background)"},
                   "border": {"color": "var(--wp--preset--color--foreground)"}},
        ":focus": {"outline": {"color": "var(--wp--preset--color--foreground)", "offset": "3px", "style": "solid", "width": "2px"}},
    }
    if v["shadow"].startswith("6px"):
        button["shadow"] = "4px 4px 0 var(--wp--preset--color--foreground)"
    return {
        "color": {"background": "var(--wp--preset--color--background)", "text": "var(--wp--preset--color--foreground)"},
        "typography": {"fontFamily": "var(--wp--preset--font-family--body)", "fontSize": "var(--wp--preset--font-size--medium)", "lineHeight": "1.6"},
        "elements": {
            "heading": {
                "typography": {
                    "fontFamily": "var(--wp--preset--font-family--heading)",
                    "fontWeight": v["heading_weight"],
                    "textTransform": v["heading_transform"],
                    "letterSpacing": v["heading_spacing"],
                    "lineHeight": "1.15",
                },
            },
            "link": {
                "color": {"text": "var(--wp--preset--color--primary)"},
                ":hover": {"color": {"text": "var(--wp--preset--color--foreground)"}},
            },
            "button": button,
            "caption": {"color": {"text": "var(--wp--preset--color--muted)"}, "typography": {"fontSize": "var(--wp--preset--font-size--small)"}},
        },
        "blocks": {
            "core/separator": {"color": {"text": "var(--wp--preset--color--accent)"}},
            "core/quote": {"border": {"left": {"color": "var(--wp--preset--color--accent)", "width": "3px", "style": "solid"}}},
            "core/site-title": {"typography": {"fontFamily": "var(--wp--preset--font-family--heading)", "fontWeight": v["heading_weight"], "textTransform": v["heading_transform"]}},
            "core/navigation": {"typography": {"fontSize": "var(--wp--preset--font-size--small)", "textTransform": v["label_transform"], "letterSpacing": v["label_spacing"]}},
        },
    }


BASE_SETTINGS = {
    "appearanceTools": True,
    "useRootPaddingAwareAlignments": True,
    "layout": {"contentSize": "760px", "wideSize": "1280px"},
    "color": {"defaultPalette": False, "defaultGradients": False, "defaultDuotone": False},
    "typography": {
        "defaultFontSizes": False,
        "fluid": True,
        "fontSizes": [
            {"slug": "small", "name": "Small", "size": "0.875rem", "fluid": False},
            {"slug": "medium", "name": "Medium", "size": "1.0625rem", "fluid": False},
            {"slug": "large", "name": "Large", "size": "1.375rem", "fluid": {"min": "1.25rem", "max": "1.5rem"}},
            {"slug": "x-large", "name": "Extra large", "size": "2rem", "fluid": {"min": "1.6rem", "max": "2.25rem"}},
            {"slug": "xx-large", "name": "Huge", "size": "3rem", "fluid": {"min": "2.25rem", "max": "3.5rem"}},
            {"slug": "display", "name": "Display", "size": "4.5rem", "fluid": {"min": "2.75rem", "max": "5.5rem"}},
        ],
    },
    "spacing": {
        "defaultSpacingSizes": False,
        "spacingSizes": [
            {"slug": "20", "name": "XS", "size": "0.5rem"},
            {"slug": "30", "name": "S", "size": "1rem"},
            {"slug": "40", "name": "M", "size": "clamp(1.25rem, 2.5vw, 2rem)"},
            {"slug": "50", "name": "L", "size": "clamp(2rem, 5vw, 3.5rem)"},
            {"slug": "60", "name": "XL", "size": "clamp(3rem, 8vw, 6rem)"},
        ],
        "units": ["px", "em", "rem", "%", "vw", "vh"],
    },
}


def deep_merge(a, b):
    out = dict(a)
    for k, val in b.items():
        out[k] = deep_merge(out[k], val) if isinstance(val, dict) and isinstance(out.get(k), dict) else val
    return out


def main():
    default = VARIATIONS[0]
    theme = {
        "$schema": "https://schemas.wp.org/trunk/theme.json",
        "version": 3,
        "settings": deep_merge(BASE_SETTINGS, settings(default)),
        "styles": deep_merge(styles(default), {"spacing": {"blockGap": "1.5rem", "padding": {"left": "var(--wp--preset--spacing--40)", "right": "var(--wp--preset--spacing--40)"}}}),
        "templateParts": [
            {"name": "header", "title": "Header", "area": "header"},
            {"name": "footer", "title": "Footer", "area": "footer"},
        ],
        "customTemplates": [
            {"name": "page-no-title", "title": "Page without title", "postTypes": ["page"]},
        ],
    }
    with open(os.path.join(ROOT, "theme.json"), "w") as f:
        json.dump(theme, f, indent=2, ensure_ascii=False)
        f.write("\n")
    os.makedirs(os.path.join(ROOT, "styles"), exist_ok=True)
    for v in VARIATIONS:
        data = {
            "$schema": "https://schemas.wp.org/trunk/theme.json",
            "version": 3,
            "title": v["title"],
            "settings": settings(v),
            "styles": styles(v),
        }
        with open(os.path.join(ROOT, "styles", v["slug"] + ".json"), "w") as f:
            json.dump(data, f, indent=2, ensure_ascii=False)
            f.write("\n")
    print("theme.json + %d variations written" % len(VARIATIONS))


if __name__ == "__main__":
    main()
