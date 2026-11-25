window.seminarSpeakers = (initial = []) => ({
    nextKey: 0,
    speakers: [],
    init() {
        this.speakers = (Array.isArray(initial) ? initial : []).map(speaker => ({
            key: this.nextKey++, name: speaker.name || '', title: speaker.title || '', company: speaker.company || '',
        }));
    },
    add() {
        if (this.speakers.length < 10) {
            this.speakers.push({ key: this.nextKey++, name: '', title: '', company: '' });
            this.$nextTick(() => {
                const fields = this.$refs.speakerList.querySelectorAll('input[name$="[name]"]');
                fields[fields.length - 1]?.focus();
            });
        }
    },
    remove(key) {
        this.speakers = this.speakers.filter(speaker => speaker.key !== key);
    },
});
