(() => {
    const active = '.fi-fo-rich-editor.sk-editor-fullscreen'
    const toggle = '[data-editor-fullscreen-toggle]'

    function setFullscreen(editor, expanded) {
        const button = editor.querySelector(toggle)
        editor.classList.toggle('sk-editor-fullscreen', expanded)
        button?.setAttribute('aria-pressed', String(expanded))
        const target = expanded ? editor.querySelector('.ProseMirror') : button
        target?.focus({ preventScroll: true })
    }

    document.addEventListener('gp-fullscreen-toggle', event => {
        const editor = event.target.closest('.fi-fo-rich-editor')
        if (!editor) return
        const current = document.querySelector(active)
        if (current && current !== editor) setFullscreen(current, false)
        setFullscreen(editor, !editor.matches(active))
    })

    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || event.defaultPrevented || event.isComposing) return
        const editor = document.querySelector(active)
        if (!editor || event.target.closest('[role="menu"],[role="listbox"]')) return
        const dialog = event.target.closest('dialog, [role="dialog"]')
        if (dialog && !dialog.contains(editor)) return
        event.preventDefault()
        event.stopPropagation()
        setFullscreen(editor, false)
    }, true)
})()
