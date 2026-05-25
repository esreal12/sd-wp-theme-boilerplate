# CLAUDE.md — SD WordPress Theme Project

> **Before anything else:** Read `project-context/PROJECT-README.md` for client name, Figma link, staging URL, and current status. Read `project-context/issues/prd.md` for requirements. Each file in `project-context/issues/NNN-*.md` is a discrete, workable task.

---

## Stack

- **PHP**: 8.2+
- **WordPress**: 6.5+
- **Build**: Vite
- **CSS**: SCSS + BEM
- **Interactividad**: Alpine.js
- **Animaciones**: GSAP (dynamic import only — never load globally)
- **Bloques**: Gutenberg custom, server-side rendering (render.php) por defecto
- **Campos personalizados**: nativos (sin ACF ni Meta Box)
- **Multiidioma**: Confirmar con el cliente

---

## Workflow por defecto

Para cualquier tarea no trivial:

1. Analizar el problema
2. Proponer plan
3. Identificar archivos afectados, riesgos, edge cases, impacto en performance/SEO
4. Esperar aprobación

**NO modificar archivos hasta que Israel escriba explícitamente:**
- `implement` / `proceed` / `execute` / `puede editar` / `puede implementar`

---

## Reglas PHP

- Prefijo `THEME_PREFIX_` en todas las funciones, hooks y variables globales
- Sanitizar en entrada, escapar en salida (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`)
- Nonces en todos los formularios y endpoints AJAX
- `$wpdb->prepare()` obligatorio en todas las queries SQL
- PHPDoc en todas las funciones públicas con `@since`, `@param`, `@return`
- Comentario explicando el "por qué" en cada `add_action` y `add_filter`
- `functions.php` es solo un loader — máximo 50 líneas
- Toda la lógica vive en `inc/` organizada por carpetas

---

## Reglas SCSS y frontend

- Tokens de diseño centralizados en `src/scss/abstracts/_variables.scss`
- Sin valores mágicos — todos los colores, espaciados y tipografías desde variables
- Sin `!important` (si aparece, debe tener comentario justificándolo)
- Sin jQuery — Alpine.js o vanilla JS únicamente
- `prefers-reduced-motion` verificado antes de cualquier animación GSAP

---

## Reglas Gutenberg

- `apiVersion: 3` en todos los `block.json`
- `render.php` por defecto (server-side rendering)
- Assets del bloque encolados condicionalmente, solo en páginas que los usan
- `get_block_wrapper_attributes()` siempre en `render.php`
- Accesibilidad WCAG 2.1 AA en todos los bloques

---

## Performance

- Imágenes con `width` y `height` explícitos siempre (previene CLS)
- Hero images con `fetchpriority="high"`, sin `loading="lazy"`
- Fuentes self-hosted con `font-display: swap`
- Scripts con `defer` donde corresponda

---

## Seguridad

- Sin `eval()` ni `base64_decode()` sobre input dinámico
- Sin inclusión de archivos desde input del usuario
- Capability checks antes de toda acción privilegiada
- No usar `query_posts()` — siempre `WP_Query`

---

## Lo que Claude no debe hacer

- No instalar ni sugerir ACF o Meta Box
- No usar jQuery bajo ninguna circunstancia
- No escribir lógica directamente en `functions.php`
- No generar código sin arquitectura aprobada primero
- No cargar GSAP globalmente
- No modificar archivos de `assets/dist/` — los genera Vite

---

## Pipeline de desarrollo

```
/sd-wp-project-driver        → orquesta el pipeline completo desde project-context/
        ↓
grill-with-docs              → alinear con documentación del cliente
write-a-prd                  → documentar requerimientos
prd-to-issues                → convertir PRD en issues
        ↓
wordpress-theme-architect    → arquitectura del tema (requerida antes de código)
figma-to-wordpress           → flujo Figma a código (fases 1–5 antes de implementar)
        ↓
gutenberg-block-developer    → bloques custom
frontend-ui-engineer         → SCSS, Alpine.js, GSAP, Vite
        ↓
wordpress-performance-engineer  → Core Web Vitals
wordpress-security-reviewer     → seguridad
wordpress-documentation         → PHPDoc, READMEs
        ↓
code-reviewer                → antes de cada merge
sd-deliverable-handoff       → entrega al cliente
```

---

## Arquitectura aprobada

> Completar después de ejecutar `wordpress-theme-architect` y recibir aprobación.

```
[PEGAR TREE DE CARPETAS APROBADO AQUÍ]
```

### CPTs registrados
| Nombre | Slug | Taxonomías |
|--------|------|------------|
| | | |

### Bloques planificados
| Bloque | Archivo render | Estado |
|--------|----------------|--------|
| | | ⬜ pendiente |
