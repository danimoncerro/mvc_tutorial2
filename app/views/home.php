<?php
$title = 'Home Page';
ob_start();
?>

<script src="<?= BASE_URL ?>frontend/js/components/HomeHeading.js"></script>
<script src="<?= BASE_URL ?>frontend/js/components/ProductCard.js"></script>
<script src="<?= BASE_URL ?>frontend/js/components/HomeCategoryFilter.js"></script>



<div id="app" class="container">
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <home-heading :title="title" :totalproducts="totalproducts"> </home-heading>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Pret</h5>
                </div>
                <div class="price-filter px-3 py-3 border-bottom">
                    <div class="row g-2 align-items-end">
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Minim</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">RON</span>
                                <input
                                    type="number"
                                    class="form-control"
                                    v-model.number="min_price"
                                    :min="priceMinLimit"
                                    :max="priceMaxLimit"
                                    step="1"
                                    placeholder="0"
                                >
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Maxim</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">RON</span>
                                <input
                                    type="number"
                                    class="form-control"
                                    v-model.number="max_price"
                                    :min="priceMinLimit"
                                    :max="priceMaxLimit"
                                    step="1"
                                    placeholder="0"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="dual-range-slider mt-3">
                        <label class="form-label small text-muted mb-1">Slider minim</label>
                        <input
                            type="range"
                            class="form-range"
                            v-model.number="min_price"
                            :min="priceMinLimit"
                            :max="priceMaxLimit"
                            step="1"
                        >
                        <label class="form-label small text-muted mb-1 mt-2">Slider maxim</label>
                        <input
                            type="range"
                            class="form-range"
                            v-model.number="max_price"
                            :min="priceMinLimit"
                            :max="priceMaxLimit"
                            step="1"
                        >
                        <div class="d-flex justify-content-between mt-1 price-slider-limits">
                            <small>{{ priceMinLimit }} RON</small>
                            <small>{{ priceMaxLimit }} RON</small>
                        </div>
                    </div>

                    <p v-if="priceValidationMessage" class="price-validation-message mt-2 mb-0">{{ priceValidationMessage }}</p>
                    <div class="price-filter-summary mt-2">
                        Interval selectat: <strong>{{ min_price }}</strong> - <strong>{{ max_price }}</strong> RON
                    </div>
                </div>
                <div class="card-header bg-light">
                    <h5 class="mb-0">Categorii</h5>
                </div>
                <div class="list-group list-group-flush">
                    <home-category-filter :categories="categories" 
                        :selected-category="selectedCategory" 
                        :totalproducts="totalproducts"
                        @category-selected="onCategorySelected"></home-category-filter>
                    
                </div>
            </div>
        </div>

        <div v-if="loading">
            <h1> Loading cards ... </h1>
        </div>
        <div v-else>
            <div class="col-lg-9">
                <div class="row" v-if="products.length > 0">
                    <div class="col-md-6 col-xl-4 mb-4" 
                        v-for="product in products" :key="product.id">
                        <div class="card h-100 shadow-sm border-0">
                            <product-card :product="product"></product-card>
                            <?php
                            if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'client'): ?>
                                <div class="card-footer bg-white border-0 pt-0">
                                    <button class="btn btn-warning btn-sm" @click="addToCart(product)" title="Adaugă în coș">
                                        <i class="bi bi-cart-plus"></i>
                                        Adaugă în coș
                                    </button>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                </div>

                <!-- Paginație -->
                <div v-if="totalPages > 1" class="d-flex justify-content-center align-items-center gap-2 mt-5">
                    <button 
                        class="btn btn-outline-primary btn-sm" 
                        @click="goToPreviousPage"
                        :disabled="currentPage === 1">
                        ← Pagina anterioară
                    </button>
                    
                    <span class="text-muted">
                        Pagina {{ currentPage }} din {{ totalPages }}
                    </span>

                    <button 
                        class="btn btn-outline-primary btn-sm"
                        @click="goToNextPage"
                        :disabled="currentPage === totalPages">
                        Pagina următoare →
                    </button>
                </div>

                <div v-else class="text-center py-5 bg-light rounded-3">
                    <p class="text-muted mb-0">Nu există produse disponibile pentru categoria selectată.</p>
                </div>
            </div>
        </div>
    </div>

</div>


<!-- Aici incepe Vue.js -->

<script>
    const { createApp, ref, onMounted, onBeforeUnmount, watch } = Vue;

    const app = createApp({

        components: {
            'home-heading': HomeHeading,
            'product-card': ProductCard,
            'home-category-filter': HomeCategoryFilter,
        },

        setup() {
            const title = ref("Home page");

            const products = ref([]);
            const totalproducts = ref(0);
            const categories = ref([]);
            const selectedCategory = ref(0);
            const priceMinLimit = ref(0);
            const priceMaxLimit = ref(1000);
            const min_price = ref(1);
            const max_price = ref(99999);
            const priceValidationMessage = ref('');
            const loading = ref(true);
            const currentPage = ref(1);
            const totalPages = ref(0);
            const perPage = ref(30);

            let priceDebounceTimer = null;
            let isAdjustingPrice = false;

            const showProducts = () => {
                axios.get('<?= BASE_URL ?>api/products', {
                    params: {
                        per_page: perPage.value,
                        page: currentPage.value,
                        sort: 'price',
                        order: 'asc',
                        category_id: selectedCategory.value,
                        min_price: min_price.value,
                        max_price: max_price.value
                    }
                
                })
                .then(response => {
                    products.value = response.data.products;
                    totalproducts.value = response.data.total_products;
                    totalPages.value = response.data.total_pages;
                    currentPage.value = response.data.current_page;
                    loading.value = false;
                })
                .catch(error => {
                    console.error('API Error:', error);
                    loading.value = false;

                });

            }

            const onCategorySelected = (categoryid) => {
                selectedCategory.value = categoryid;
                currentPage.value = 1;
                showProducts();
            };

            const goToPreviousPage = () => {
                if (currentPage.value > 1) {
                    currentPage.value--;
                    loading.value = true;
                    showProducts();
                    window.scrollTo(0, 0);
                }
            }

            const goToNextPage = () => {
                if (currentPage.value < totalPages.value) {
                    currentPage.value++;
                    loading.value = true;
                    showProducts();
                    window.scrollTo(0, 0);
                }
            }

            const showCategories = () => {
                axios.get('<?= BASE_URL ?>api/categories', {
                    params: {
                        per_page: 100,
                        page: 1,
                        sort: 'name',
                        order: 'asc',
                        min_price: min_price.value,
                        max_price: max_price.value
                    }
                })
                .then(response => {
                    categories.value = response.data.categories;
                })
                .catch(error => {
                    console.error('API Error:', error);
                });
            }

            const addToCart = (product) => {
                axios.get('<?= BASE_URL ?>cart/add', {
                    params: {
                        product_id: product.id,
                        quantity: 1
                    }
                })
                .then(() => {
                    alert(`Produsul "${product.name}" a fost adaugat in cos!`);
                })
                .catch(error => {
                    console.error('API Error:', error);
                });
            }

            const scheduleProductsRefresh = () => {
                if (priceDebounceTimer) {
                    clearTimeout(priceDebounceTimer);
                }

                priceDebounceTimer = setTimeout(() => {
                    showProducts();
                    showCategories();
                }, 350);
            }

            const normalizePriceValue = (value, fallbackValue) => {
                const numericValue = Number(value);

                if (Number.isNaN(numericValue)) {
                    return fallbackValue;
                }

                if (numericValue < priceMinLimit.value) {
                    return priceMinLimit.value;
                }

                if (numericValue > priceMaxLimit.value) {
                    return priceMaxLimit.value;
                }

                return numericValue;
            }

            const applyPriceValidation = (source) => {
                const initialMin = min_price.value;
                const initialMax = max_price.value;

                min_price.value = normalizePriceValue(min_price.value, priceMinLimit.value);
                max_price.value = normalizePriceValue(max_price.value, priceMaxLimit.value);

                if (min_price.value > max_price.value) {
                    if (source === 'min') {
                        max_price.value = min_price.value;
                    } else {
                        min_price.value = max_price.value;
                    }

                    priceValidationMessage.value = 'Intervalul a fost ajustat automat pentru ca minimul sa nu depaseasca maximul.';
                } else if (initialMin !== min_price.value || initialMax !== max_price.value) {
                    priceValidationMessage.value = `Valorile trebuie sa fie intre ${priceMinLimit.value} si ${priceMaxLimit.value} RON.`;
                } else {
                    priceValidationMessage.value = '';
                }
            }

            watch(min_price, () => {
                if (isAdjustingPrice) {
                    return;
                }

                isAdjustingPrice = true;
                applyPriceValidation('min');
                isAdjustingPrice = false;
                scheduleProductsRefresh();
            })

            watch(max_price, () => {
                if (isAdjustingPrice) {
                    return;
                }

                isAdjustingPrice = true;
                applyPriceValidation('max');
                isAdjustingPrice = false;
                scheduleProductsRefresh();
                
            })

            onMounted(() => {
                applyPriceValidation('max');
                showProducts();
                showCategories();
            })

            onBeforeUnmount(() => {
                if (priceDebounceTimer) {
                    clearTimeout(priceDebounceTimer);
                }
            })

            return {
                title,
                totalproducts,
                products,
                selectedCategory,
                categories,
                addToCart,
                min_price,
                max_price,
                priceMinLimit,
                priceMaxLimit,
                priceValidationMessage,
                onCategorySelected,
                loading,
                currentPage,
                totalPages,
                perPage,
                goToPreviousPage,
                goToNextPage
            }
        }
    })

    app.mount('#app');
</script>



<?php
$content = ob_get_clean();
require_once 'layout.php';