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

    listener: null,

    /** A linked file opens at its end, where the newest entries are */
    jumpToEndAfterLoad: false,

    init() {
        // Texts without a translation stay in English
        const { defaultEnglishMessages } = ace.require('ace/lib/default_english_messages')
        ace.config.setMessages({ ...defaultEnglishMessages, ...messages })

        this.editor = ace.edit(this.$refs.editor, {
            mode: 'ace/mode/ini',
            readOnly: true,
            maxLines,
            minLines,
            fontSize
        });

        this.listener = (event) => {
            this.editor.session.setValue(event.detail.content)

            if (this.jumpToEndAfterLoad) {
                this.jumpToEndAfterLoad = false
                this.jumpToEnd()
            }
        }

        window.addEventListener('logContentUpdated', this.listener)

        // The file is already selected when the page was opened with a link to it
        if (this.$wire.logFile) {
            this.jumpToEndAfterLoad = true
            this.$wire.refresh()
        }
    },

    destroy() {
        window.removeEventListener('logContentUpdated', this.listener)

        this.editor.destroy()
    },

    jumpToEnd() {
        this.editor.gotoLine(this.editor.session.getLength())
    },

    search() {
        this.editor.execCommand('find')
    },

    jumpToStart() {
        this.editor.gotoLine(0)
    }
})
