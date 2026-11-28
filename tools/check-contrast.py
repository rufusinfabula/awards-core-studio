#!/usr/bin/env python3
"""
Checks the colour contrast (WCAG 2.1) of every style variation, light and dark, for the pairs
the theme and Awards Core Engine actually use. Exits with 1 when a pair is below its minimum.

Usage: python3 tools/check-contrast.py   (from the theme folder)
"""
import importlib.util
import os
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
spec = importlib.util.spec_from_file_location("build_styles", os.path.join(ROOT, "tools", "build-styles.py"))
bs = importlib.util.module_from_spec(spec)
spec.loader.exec_module(bs)

# (text, on, minimum, where): 4.5 for text, 3 for large text and non-text parts (WCAG 1.4.11).
PAIRS = [
    ("foreground", "background", 4.5, "body text"),
    ("foreground", "surface", 4.5, "text on cards, footer"),
    ("muted", "background", 4.5, "labels, captions, dates"),
    ("muted", "surface", 4.5, "labels on cards"),
    ("primary", "background", 4.5, "links"),
    ("primary", "surface", 4.5, "links on cards"),
    ("background", "primary", 4.5, "button text, open-phase badge"),
    ("background", "foreground", 4.5, "button text on hover"),
    ("ink", "winner", 4.5, "winner badge"),
    ("ink", "honor", 4.5, "honourable mention badge"),
]
# Not checked, on purpose: accent separators and the winner frame are decorative (the winner
# always has its badge with a label); focus outlines use the foreground colour.


def luminance(hex_colour):
    h = hex_colour.lstrip("#")
    rgb = [int(h[i:i + 2], 16) / 255 for i in (0, 2, 4)]
    lin = [c / 12.92 if c <= 0.04045 else ((c + 0.055) / 1.055) ** 2.4 for c in rgb]
    return 0.2126 * lin[0] + 0.7152 * lin[1] + 0.0722 * lin[2]


def ratio(a, b):
    la, lb = sorted((luminance(a), luminance(b)), reverse=True)
    return (la + 0.05) / (lb + 0.05)


def main():
    failures = 0
    for v in bs.VARIATIONS:
        for scheme in ("light", "dark"):
            colours = dict(zip(bs.SLUGS, v[scheme]))
            # Badge text: foreground in light, background in dark (style.css).
            colours["ink"] = colours["foreground" if "light" == scheme else "background"]
            for text, on, minimum, where in PAIRS:
                r = ratio(colours[text], colours[on])
                if r < minimum:
                    failures += 1
                    print(f"{v['title']:10} {scheme:5} {text:>10} on {on:<10} {r:5.2f} < {minimum}  ({where}: {colours[text]} on {colours[on]})")
    print(f"{failures} pair(s) below the minimum" if failures else "All pairs pass")
    return 1 if failures else 0


if __name__ == "__main__":
    sys.exit(main())
