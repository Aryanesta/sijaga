export function ansafeLiveDatetime() {
    return {
        now: new Date(),
        intervalId: null,

        init() {
            this.intervalId = setInterval(() => {
                this.now = new Date();
            }, 1000);
        },

        destroy() {
            if (this.intervalId !== null) {
                clearInterval(this.intervalId);
            }
        },

        dateLabel() {
            return this.now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            });
        },

        digitalTimeLabel() {
            const hours = String(this.now.getHours()).padStart(2, '0');
            const minutes = String(this.now.getMinutes()).padStart(2, '0');
            const seconds = String(this.now.getSeconds()).padStart(2, '0');

            return `${hours}:${minutes}:${seconds}`;
        },

        shiftLabel() {
            const hour = this.now.getHours();

            if (hour >= 6 && hour < 14) {
                return 'Shift Pagi';
            }

            if (hour >= 14 && hour < 22) {
                return 'Shift Sore';
            }

            return 'Shift Malam';
        },

        secondDegrees() {
            return this.now.getSeconds() * 6;
        },

        minuteDegrees() {
            return this.now.getMinutes() * 6 + this.now.getSeconds() * 0.1;
        },

        hourDegrees() {
            const hours = this.now.getHours() % 12;

            return hours * 30 + this.now.getMinutes() * 0.5;
        },
    };
}
