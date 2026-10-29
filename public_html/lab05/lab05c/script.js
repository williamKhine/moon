Vue.createApp({
  data() {
    return { expanded: false };
  },
  methods: {
    openImage() {
      this.expanded = true;
      this.$nextTick(() => this.$refs.close.focus({ preventScroll: true }));
    },
    closeImage() {
      this.expanded = false;
      this.$nextTick(() => this.$refs.thumbnail.focus({ preventScroll: true }));
    },
  },
}).mount("#app");
