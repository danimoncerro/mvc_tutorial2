<?php
$title = 'Dashboard';
ob_start();
?>

<script src="<?= BASE_URL ?>frontend/js/components/TotalOrder.js"></script>

<div id="app">

    <h1> {{ title }} </h1>

    <total-order :orderlink="'<?= BASE_URL ?>api/order/dashboard'"></total-order>

    <div v-if="loading">
        <h1> Se incarca datele ... </h1>
    </div>
    <div v-else>

        <select v-model="days" class="form-select">
            <option value="">Toata perioada</option>
            <option value="1">24 de ore</option>
            <option value="7">o saptamana</option>
            <option value="30">o luna</option>
            <option value="365">un an</option>            
        </select>

        
        <h2> Valoare totala comenzi: {{valueOrders}} lei </h2>
    </div>

</div>

<script>
    const { createApp, ref, computed, onMounted, reactive } = Vue;

    const app = createApp({

        components: {
            'total-order': TotalOrder,
        },

        setup() {
            const title = ref('Dashboard')
            const loading = ref(true)
            const valueOrders = ref('')
            const days = ref('')

            const showOrders = () => {
                         
                axios.get('<?= BASE_URL ?>api/order/dashboard')
                    .then(response => {
                        valueOrders.value = response.data.value_order

                        loading.value = false
                    })
            }

            onMounted(() => {
                showOrders()
            })

            return{
                title,
                valueOrders,
                loading,
                days
            }
        }              

    })

    app.mount('#app');
</script>


<?php
$content = ob_get_clean();
require_once APP_ROOT . '/app/views/layout.php';