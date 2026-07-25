<template>
    <div class="container">
        <div class="wrapper">
            <h1>Website Uptime Monitor by Rahul Manek</h1>

            <select id="client" v-model="selectedId">
                <option value="">Client list</option>
                <option v-for="client in clients" :key="client.id" :value="client.id">
                    {{ client.email }}
                </option>
            </select>

            <ul v-if="selectedClient">
                <li v-for="site in selectedClient.websites" :key="site.id">
                    <a href="#" @click.prevent="openConfirm(site.url)">{{ site.url }}</a>
                </li>
            </ul>
        </div>

        <div v-if="siteUrl" class="modal-overlay" @click.self="siteUrl = null">
            <div class="modal-box">
                <p>You are about to visit {{ siteUrl }}. Do you want to continue?</p>
                <div class="modal-buttons">
                    <button type="button" class="btn btn-primary" @click="continueVisit">Continue</button>
                    <button type="button" class="btn" @click="siteUrl = null">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            clients: [],
            selectedId: '',
            siteUrl: null,
        };
    },
    computed: {
        selectedClient() {
            return this.clients.find(c => c.id === Number(this.selectedId));
        },
    },
    mounted() {
        axios.get('/api/clients').then(res => {
            this.clients = res.data;
        });
    },
    methods: {
        openConfirm(url) {
            this.siteUrl = url;
        },
        continueVisit() {
            window.open(this.siteUrl, '_blank');
            this.siteUrl = null;
        },
    },
};
</script>

<style scoped>
.container {
    display: flex;
    justify-content: center;
    padding: 3rem 1rem;
}

.wrapper {
    max-width: 480px;
}

h1 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

select {
    width: 100%;
    padding: 1rem;
    margin-bottom: 1rem;
    border: 1px solid black;
    font-size: 0.95rem;
}

a {
    color: blue;

}

.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-box {
    background: white;
    padding: 1rem;
    max-width: 350px;
}

.modal-buttons {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    justify-content: flex-end;
}

.btn {
    padding: 1rem;
    cursor: pointer;
    border: 1px solid black;
    background: white;
}

.btn-primary {
    background: blue;
    color: white;
    border: none;
}
</style>
