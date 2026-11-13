const TotalOrder = {
    name: 'TotalOrder',
    emits: [''],
    template: `
        
        <h2> Total comenzi: {{totalOrders}} </h2>
    
    `,
    props: {
        orderlink: String
    
    },
    setup(props, { emit }) {
    
        const totalOrders = ref('')

        const showOrders = () => {
                         
        axios.get(props.orderlink)
            .then(response => {
                totalOrders.value = response.data.total_order
            
            })
        }

        onMounted(() => {
            showOrders()
        })

        return{
            totalOrders
        }
    
    },

}