<?php

declare(strict_types=1);

namespace StarterCore\Content;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Class SvgSanitizer
 *
 * Cleans an uploaded SVG down to drawing markup: an allowlist of SVG
 * elements and attributes. Scripts, event handlers (onload, onclick, …),
 * foreignObject (HTML inside the SVG), links to other documents and
 * external references in CSS are removed, and files with a DOCTYPE
 * (where XML entity attacks live) are refused.
 *
 * Uploads are already limited to users with `unfiltered_html`; this is a
 * second line of defence in case that is ever loosened, and protects
 * against a logo that was tampered with before it was uploaded.
 *
 * @package StarterCore\Content
 */
class SvgSanitizer
{
    /**
     * Elements kept (SVG local names, case-sensitive).
     */
    public const ELEMENTS = [
        'svg', 'g', 'a', 'defs', 'symbol', 'use', 'title', 'desc', 'style', 'switch',
        'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon',
        'text', 'tspan', 'textPath',
        'linearGradient', 'radialGradient', 'stop', 'clipPath', 'mask', 'pattern', 'marker',
        'filter', 'feBlend', 'feColorMatrix', 'feComponentTransfer', 'feComposite', 'feFlood',
        'feFuncA', 'feFuncB', 'feFuncG', 'feFuncR', 'feGaussianBlur', 'feMerge', 'feMergeNode',
        'feMorphology', 'feOffset', 'feDropShadow',
    ];

    /**
     * Attributes kept (lowercased), besides aria-* and data-*.
     */
    public const ATTRIBUTES = [
        'id', 'class', 'style', 'lang', 'role', 'tabindex', 'xml:space', 'xmlns', 'xmlns:xlink',
        'version', 'viewbox', 'preserveaspectratio', 'width', 'height', 'x', 'y', 'x1', 'x2', 'y1', 'y2',
        'cx', 'cy', 'r', 'rx', 'ry', 'fx', 'fy', 'fr', 'd', 'points', 'pathlength', 'transform',
        'href', 'xlink:href', 'xlink:title',
        'fill', 'fill-opacity', 'fill-rule', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin',
        'stroke-miterlimit', 'stroke-dasharray', 'stroke-dashoffset', 'stroke-opacity', 'opacity',
        'color', 'display', 'visibility', 'overflow', 'clip-path', 'clip-rule', 'clippathunits', 'mask',
        'maskunits', 'maskcontentunits', 'filter', 'filterunits', 'primitiveunits', 'flood-color',
        'flood-opacity', 'stop-color', 'stop-opacity', 'offset', 'gradientunits', 'gradienttransform',
        'spreadmethod', 'patternunits', 'patterncontentunits', 'patterntransform',
        'marker-start', 'marker-mid', 'marker-end', 'markerwidth', 'markerheight', 'markerunits',
        'refx', 'refy', 'orient', 'font-family', 'font-size', 'font-style', 'font-weight', 'font-variant',
        'letter-spacing', 'word-spacing', 'text-anchor', 'dominant-baseline', 'alignment-baseline',
        'baseline-shift', 'text-decoration', 'writing-mode', 'dx', 'dy', 'rotate', 'textlength',
        'lengthadjust', 'startoffset', 'method', 'spacing', 'side',
        'in', 'in2', 'result', 'mode', 'type', 'values', 'operator', 'k1', 'k2', 'k3', 'k4',
        'stddeviation', 'edgemode', 'radius', 'slope', 'intercept', 'amplitude', 'exponent',
        'tablevalues', 'color-interpolation-filters', 'shape-rendering', 'image-rendering',
        'text-rendering', 'vector-effect', 'mix-blend-mode', 'isolation', 'enable-background',
    ];

    /**
     * Sanitize SVG markup.
     *
     * @param string $svg SVG file contents.
     *
     * @return string|null Clean SVG, or null when it isn't a safe, parsable SVG.
     */
    public static function sanitize(string $svg): ?string
    {
        // Entity declarations (XXE, "billion laughs") live in the DOCTYPE.
        if ('' === trim($svg) || false !== stripos($svg, '<!DOCTYPE') || false !== stripos($svg, '<!ENTITY')) {
            return null;
        }

        $previous = libxml_use_internal_errors(true);
        $dom      = new DOMDocument();
        $loaded   = $dom->loadXML($svg, LIBXML_NONET | LIBXML_NOBLANKS);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->documentElement;

        if (! $loaded || ! $root instanceof DOMElement || 'svg' !== $root->localName) {
            return null;
        }

        self::clean($root);

        // Comments and processing instructions outside the root element.
        foreach (iterator_to_array($dom->childNodes) as $node) {
            if ($node !== $root) {
                $dom->removeChild($node);
            }
        }

        $xml = $dom->saveXML($root);

        return false === $xml ? null : '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . $xml . "\n";
    }

    /**
     * Remove disallowed children and attributes, recursively.
     *
     * @param DOMElement $element Element to clean.
     */
    private static function clean(DOMElement $element): void
    {
        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name  = strtolower($attribute->nodeName);
            $value = (string) $attribute->value;

            if (! self::allowedAttribute($name) || ! self::safeValue($name, $value)) {
                $element->removeAttributeNode($attribute);
            }
        }

        foreach (iterator_to_array($element->childNodes) as $child) {
            self::cleanNode($element, $child);
        }
    }

    /**
     * Keep, clean or remove one child node.
     *
     * @param DOMElement $parent Parent element.
     * @param DOMNode    $child  Child node.
     */
    private static function cleanNode(DOMElement $parent, DOMNode $child): void
    {
        if ($child instanceof DOMElement) {
            if (! in_array($child->localName, self::ELEMENTS, true)) {
                $parent->removeChild($child);

                return;
            }

            if ('style' === $child->localName) {
                $child->textContent = self::cleanCss($child->textContent);
            }

            self::clean($child);

            return;
        }

        // Text and CDATA are fine (style content is cleaned above);
        // comments and processing instructions go.
        if (! in_array($child->nodeType, [XML_TEXT_NODE, XML_CDATA_SECTION_NODE], true)) {
            $parent->removeChild($child);
        }
    }

    /**
     * Whether an attribute name is on the allowlist.
     *
     * @param string $name Lowercased attribute name.
     */
    private static function allowedAttribute(string $name): bool
    {
        return in_array($name, self::ATTRIBUTES, true)
            || str_starts_with($name, 'aria-')
            || str_starts_with($name, 'data-');
    }

    /**
     * Whether an allowed attribute's value is safe.
     *
     * @param string $name  Lowercased attribute name.
     * @param string $value Attribute value.
     */
    private static function safeValue(string $name, string $value): bool
    {
        // Links may only point inside the file (#id).
        if (in_array($name, ['href', 'xlink:href'], true)) {
            return str_starts_with(trim($value), '#');
        }

        $compact = strtolower((string) preg_replace('/[\s\x00-\x1f]+/', '', $value));

        if (str_contains($compact, 'javascript:') || str_contains($compact, 'expression(')) {
            return false;
        }

        if ('style' === $name) {
            return self::cleanCss($value) === $value;
        }

        // url() only to something in the file, e.g. fill="url(#gradient)".
        return ! preg_match('/url\(\s*[\'"]?\s*(?!#)/i', $value);
    }

    /**
     * Remove @import rules and url() references to other files from CSS.
     *
     * @param string $css CSS.
     */
    private static function cleanCss(string $css): string
    {
        $css = (string) preg_replace('/@import\b[^;]*;?/i', '', $css);
        $css = (string) preg_replace('/url\(\s*[\'"]?\s*(?!#)[^)]*\)/i', 'none', $css);

        return (string) preg_replace('/expression\s*\(|javascript\s*:/i', '', $css);
    }
}
