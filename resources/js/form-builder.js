document.addEventListener('alpine:init', () => {
    Alpine.data('formBuilder', () => ({
        questions: [],
        activeQuestionIndex: null,
        activeTab: 'pertanyaan',

        init(initialQuestions) {
            // Ambil data awal dari Blade dan siapkan
            this.questions = (initialQuestions || []).map(q => ({...q, options: q.options || []}));
            
            // Jika form masih kosong, tambahkan satu pertanyaan secara otomatis
            if (this.questions.length === 0) {
                this.addQuestion();
            }
            // Set pertanyaan pertama sebagai yang aktif
            this.setActiveQuestion(0);
        },

        setActiveQuestion(index) {
            this.activeQuestionIndex = index;
        },

        addQuestion(index = null) {
            const newQuestion = {
                id: null,
                question_text: '',
                question_type: 'text',
                is_required: false,
                options: []
            };

            // Sisipkan pertanyaan baru di bawah pertanyaan yang aktif
            if (index !== null && index < this.questions.length) {
                this.questions.splice(index + 1, 0, newQuestion);
                this.setActiveQuestion(index + 1);
            } else {
                // Atau tambahkan di akhir jika tidak ada yang aktif
                this.questions.push(newQuestion);
                this.setActiveQuestion(this.questions.length - 1);
            }
        },

        removeQuestion(index) {
            this.questions.splice(index, 1);
            // Atur ulang pertanyaan aktif agar tidak error
            if (this.activeQuestionIndex >= index && this.questions.length > 0) {
                this.setActiveQuestion(Math.max(0, this.activeQuestionIndex - 1));
            } else if (this.questions.length > 0) {
                this.setActiveQuestion(0);
            } else {
                this.activeQuestionIndex = null;
            }
        },

        addOption(questionIndex) {
            if (this.questions[questionIndex]) {
                this.questions[questionIndex].options.push({ text: '' });
            }
        },

        removeOption(questionIndex, optionIndex) {
            if (this.questions[questionIndex]) {
                this.questions[questionIndex].options.splice(optionIndex, 1);
            }
        }
    }));
});
