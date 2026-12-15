<?php
$title = 'Dashboard';
ob_start();
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= BASE_URL ?>frontend/js/components/TotalOrder.js"></script>




<div id="app">

    <h1> {{ title }} </h1>

    <div>
    <canvas id="myChart"
        data-orders="<?= htmlspecialchars(
            json_encode($chartData, JSON_THROW_ON_ERROR),
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
        ></canvas>
    </div>
    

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

        <h2>Total orders: {{ totalOrders }}</h2>
        <h2> Valoare totala comenzi: {{ valueOrders }} lei </h2>
        <h2>Topul celor mai vandute produse:</h2>
        <select v-model="top" class="form-select" @change="topProducts">
            <option value="">toate produsele</option>
            <option value="3">top 3 produse</option>
            <option value="10">top 10 produse</option>
            <option value="100">top 100 produse</option>           
        </select>
        <br>
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th>
                        Produs 
                    </th>
                    <th>
                        Id produs
                    </th>
                    <th>Nr comenzi</th>
                </tr>
            </thead>
        
            <tbody>
                <tr v-for="product in products" :key="product.id">
                   
                    <td 
                        class="product-name-cell"
                        @mouseenter="hoveredProductName = product.name"
                        @mouseleave="hoveredProductName = ''"
                        @click="hideTable(product)"
                        style="cursor: pointer;"
                    >
                        {{ product.name }}
                    </td>
                    <td>{{ product.product_id }}</td>
                    <td>{{ product.nr }}</td> 
                </tr>
            </tbody>
        </table>

    </div>

</div>

<script>

    
    
    

    const { createApp, ref, computed, onMounted, reactive, watch } = Vue;

    const app = createApp({

        components: {
            'total-order': TotalOrder,
        },

        setup() {
            const title = ref('Dashboard')
            const loading = ref(true)
            const valueOrders = ref('')
            const days = ref('')
            const totalOrders = ref('')
            const top = ref(10)
            const products = ref('')
        

            const showOrders = (d='') => {
                         
                axios.get('<?= BASE_URL ?>api/order/dashboard?days=' + d)
                    .then(response => {
                        valueOrders.value = response.data.value_order
                        totalOrders.value = response.data.total_order

                        loading.value = false
                    })
            }

            const topProducts = (p='') => {
                axios.get('<?= BASE_URL ?>api/order/dashboard/top_products?top=' + top.value)
                    .then(response => {
                        products.value = response.data;
                    })
                    .catch(error => {
                    console.error('API Error:', error);
                });

            }
 
            watch(days, () => {
                console.log("days:" + days.value)

                showOrders(days.value)
            })

            onMounted(() => {
                showOrders()
                topProducts()

                const ctx = document.getElementById('myChart');
                const orders = JSON.parse(ctx.dataset.orders);

                

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                    labels: orders.labels,
                    datasets: [{
                        label: '# of Orders',
                        data: orders.values,
                        borderWidth: 1
                    }]
                    },
                    options: {
                    scales: {
                        y: {
                        beginAtZero: true
                        }
                    }
                    }
                });
            })

            return{
                title,
                valueOrders,
                loading,
                days,
                totalOrders,
                top,
                topProducts,
                products
            }
        }              

    })

    app.mount('#app');
</script>


<?php
$content = ob_get_clean();
require_once APP_ROOT . '/app/views/layout.php';