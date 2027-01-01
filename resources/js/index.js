import ace from 'ace-builds'
import 'ace-builds/src-noconflict/mode-ini'
import 'ace-builds/src-noconflict/ext-searchbox'

export default ({
    maxLines,
    minLines,
    fontSize,
    messages,
}) => ({
    /** @type {ace.Ace.Editor} */
    editor: null,

    /** A linked file opens at its end, where the newest entries are */
    jumpToEndAfterLoad: false,

    init() {
        // Texts without a translation stay in English (and Ace logs no warning about them)
        ace.config.setMessages(new Proxy(messages, { get: (texts, text) => texts[text] ?? text }))

        this.editor = ace.edit(this.$refs.editor, {
            mode: 'ace/mode/ini',
            readOnly: true,
            maxLines,
            minLines,
            fontSize
        });

        window.addEventListener('logContentUpdated', e => {
            this.editor.session.setValue(e.detail.content)

            if (this.jumpToEndAfterLoad) {
                this.jumpToEndAfterLoad = false
                this.jumpToEnd()
            }
        })

        // The file is already selected when the page was opened with a link to it
        if (this.$wire.logFile) {
            this.jumpToEndAfterLoad = true
            this.$wire.refresh()
        }
    },

    jumpToEnd() {
        this.editor.gotoLine(this.editor.session.doc.$lines.length)
    },

    search() {
        this.editor.execCommand('find')
    },

    jumpToStart() {
        this.editor.gotoLine(0)
    }
})
