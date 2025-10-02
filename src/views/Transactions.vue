<template>
  <div class="bg-neutral-50 min-h-[calc(100vh-4rem)] py-10 px-8">
    <div class="max-w-7xl mx-auto">
      <!-- Header & Add Buttons -->
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div class="flex flex-col">
          <h1 class="text-4xl font-bold text-gray-900">Transactions</h1>
          <p class="text-lg text-gray-500">Track, add, and manage all your income and expenses</p>
        </div>

        <!--Buttons-->
        <div class="flex gap-2">
          <button @click="openExpenseModal" class="bg-red-600 text-white px-4 py-2 rounded cursor-pointer hover:bg-red-700 transition">
            Add Expense
          </button>

          <button @click="openIncomeModal" class="bg-green-600 text-white px-4 py-2 rounded cursor-pointer hover:bg-green-700 transition">
            Add Income
          </button>
        </div>
      </div>
      
      <div>
        <div v-if="isLoading" class="bg-white rounded-2xl border-neutral-200 border-1 p-8 text-center">
          <div class="text-gray-500">Loading transactions...</div>
        </div>
        <vue-good-table
          v-else
          :columns="columns"
          :rows="rows"
          :pagination-options="{ enabled: true, perPage: 5 }"
          :search-options="{ enabled: true }"
        />
      </div> 
      
      <!-- Add Expense Modal -->
      <div v-if="showExpenseModal" class="fixed inset-0 z-50 flex items-center justify-center backdrop-blur-[1px]">
        <div class="bg-white rounded-2xl shadow-lg w-full max-w-xl p-8 relative">
          <button @click="closeExpenseModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600">&times;</button>
          <h2 class="text-xl font-bold mb-4">Add Expense</h2>
          <form @submit.prevent="submitExpense">
            <div class="mb-4">
              <label class="block text-gray-700 mb-2">Description</label>
              <input type="text" v-model="expenseForm.description" required class="border border-gray-300 rounded px-3 py-2 w-full" placeholder="e.g. Grocery shopping" />
            </div>
            <div class="mb-4">
              <label class="block text-gray-700 mb-2">Category</label>
              <select v-model="expenseForm.category" required class="border border-gray-300 rounded px-3 py-2 w-full">
                <option value="">Select category</option>
                <option value="Food">Food & Dining</option>
                <option value="Bills">Bills & Utilities</option>
                <option value="Transport">Transportation</option>
                <option value="Entertainment">Entertainment</option>
                <option value="Health">Health & Medical</option>
                <option value="Shopping">Shopping</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="block text-gray-700 mb-2">Amount (₱)</label>
              <input type="number" v-model.number="expenseForm.amount" required min="0" step="0.01" class="border border-gray-300 rounded px-3 py-2 w-full" />
            </div>
            <div class="mb-4">
              <label class="block text-gray-700 mb-2">Date</label>
              <input type="date" v-model="expenseForm.date" required class="border border-gray-300 rounded px-3 py-2 w-full" />
            </div>
            <div class="flex justify-end gap-2 mt-4">
              <button type="button" @click="closeExpenseModal" class="cursor-pointer px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
              <button type="submit" class="cursor-pointer px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Save Expense</button>
            </div>
          </form>
        </div>
      </div>
      
      <!-- Add Income Modal -->
      <div v-if="showIncomeModal" class="fixed inset-0 z-50 flex items-center justify-center backdrop-blur-[1px]">
        <div class="bg-white rounded-2xl shadow-lg w-full max-w-xl p-8 relative">
          <button @click="closeIncomeModal" class="cursor-pointer absolute top-2 right-2 text-gray-400 hover:text-gray-600">&times;</button>
          <h2 class="text-xl font-bold mb-4">Add Income</h2>
          <form @submit.prevent="submitIncome">
            <div class="mb-4">
              <label class="block text-gray-700 mb-2">Description</label>
              <input type="text" v-model="incomeForm.description" required class="border border-gray-300 rounded px-3 py-2 w-full" placeholder="e.g. Salary, Freelance work" />
            </div>
            <div class="mb-4">
              <label class="block text-gray-700 mb-2">Source</label>
              <select v-model="incomeForm.category" required class="border border-gray-300 rounded px-3 py-2 w-full">
                <option value="">Select source</option>
                <option value="Salary">Salary</option>
                <option value="Freelance">Freelance</option>
                <option value="Business">Business</option>
                <option value="Investment">Investment</option>
                <option value="Gift">Gift</option>
                <option value="Bonus">Bonus</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="block text-gray-700 mb-2">Amount (₱)</label>
              <input type="number" v-model.number="incomeForm.amount" required min="0" step="0.01" class="border border-gray-300 rounded px-3 py-2 w-full" />
            </div>
            <div class="mb-4">
              <label class="block text-gray-700 mb-2">Date</label>
              <input type="date" v-model="incomeForm.date" required class="border border-gray-300 rounded px-3 py-2 w-full" />
            </div>
            <div class="flex justify-end gap-2 mt-4">
              <button type="button" @click="closeIncomeModal" class="cursor-pointer px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
              <button type="submit" class="cursor-pointer px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">Save Income</button>
            </div>
          </form>
        </div>
      </div>

      
    </div>
  </div>
</template>

<script setup>
  import { ref, onMounted } from 'vue'
  import ApiService from '../services/ApiService.js'

  const columns = ref([
    { label: 'Date', field: 'date' },
    { label: 'Category', field: 'category' },
    { label: 'Description', field: 'desc' },
    { label: 'Amount (₱)', field: 'amount', type: 'number', sortable: true },
  ])

  const rows = ref([])
  const isLoading = ref(true)

  // Load transactions from API
  const loadTransactions = async () => {
    try {
      isLoading.value = true
      const result = await ApiService.getTransactions()
      
      console.log('Transactions API result:', result)
      
      if (result.success) {
        rows.value = result.data
        console.log('Loaded transactions:', result.data)
        
        // If no transactions found, create sample data
        if (result.data.length === 0) {
          console.log('No transactions found, creating sample data...')
          const sampleResult = await ApiService.createSampleTransactions()
          console.log('Sample creation result:', sampleResult)
          
          if (sampleResult.success) {
            // Reload transactions after creating samples
            const reloadResult = await ApiService.getTransactions()
            if (reloadResult.success) {
              rows.value = reloadResult.data
              console.log('Reloaded transactions after sample creation:', reloadResult.data)
            }
          }
        }
      } else {
        console.error('Failed to load transactions:', result.message)
        // Show fallback message to user
        alert('Failed to load transactions: ' + result.message)
      }
    } catch (error) {
      console.error('Error loading transactions:', error)
      alert('Error loading transactions: ' + error.message)
    } finally {
      isLoading.value = false
    }
  }

  // Expense Modal
  const showExpenseModal = ref(false)
  const expenseForm = ref({ description: '', category: '', amount: '', date: '' })
  function openExpenseModal() { 
    showExpenseModal.value = true 
    // Set today's date as default
    expenseForm.value.date = new Date().toISOString().split('T')[0]
  }
  function closeExpenseModal() { 
    showExpenseModal.value = false
    expenseForm.value = { description: '', category: '', amount: '', date: '' }
  }
  async function submitExpense() {
    try {
      const result = await ApiService.addTransaction({
        description: expenseForm.value.description,
        category: expenseForm.value.category,
        amount: expenseForm.value.amount,
        type: 'expense',
        date: expenseForm.value.date
      })
      
      if (result.success) {
        // Add to local rows for immediate UI update
        rows.value.unshift({
          id: result.data.id,
          date: result.data.date,
          category: result.data.category,
          desc: result.data.description,
          amount: result.data.amount
        })
        closeExpenseModal()
        // Reload transactions to ensure accuracy
        loadTransactions()
      } else {
        console.error('Failed to add expense:', result.message)
        alert('Failed to add expense: ' + result.message)
      }
    } catch (error) {
      console.error('Error adding expense:', error)
      alert('Error adding expense')
    }
  }

  // Income Modal
  const showIncomeModal = ref(false)
  const incomeForm = ref({ description: '', category: '', amount: '', date: '' })
  function openIncomeModal() { 
    showIncomeModal.value = true 
    // Set today's date as default
    incomeForm.value.date = new Date().toISOString().split('T')[0]
  }
  function closeIncomeModal() { 
    showIncomeModal.value = false
    incomeForm.value = { description: '', category: '', amount: '', date: '' }
  }
  async function submitIncome() {
    try {
      const result = await ApiService.addTransaction({
        description: incomeForm.value.description,
        category: incomeForm.value.category,
        amount: incomeForm.value.amount,
        type: 'income',
        date: incomeForm.value.date
      })
      
      if (result.success) {
        // Add to local rows for immediate UI update
        rows.value.unshift({
          id: result.data.id,
          date: result.data.date,
          category: result.data.category,
          desc: result.data.description,
          amount: result.data.amount
        })
        closeIncomeModal()
        // Reload transactions to ensure accuracy
        loadTransactions()
      } else {
        console.error('Failed to add income:', result.message)
        alert('Failed to add income: ' + result.message)
      }
    } catch (error) {
      console.error('Error adding income:', error)
      alert('Error adding income')
    }
  }

  // Debug function
  const debugTransactions = async () => {
    // Test simple API first
    const testResult = await ApiService.testSimple()
    console.log('Simple API test result:', testResult)
    
    // Test transactions debug
    const transDebugResult = await ApiService.testTransactionsDebug()
    console.log('Transactions debug result:', transDebugResult)
    
    const debugResult = await ApiService.debugTransactions()
    console.log('Debug transactions result:', debugResult)
    
    // Also check current user session
    const profileResult = await ApiService.getUserProfile()
    console.log('Current user profile:', profileResult)
  }

  // Load transactions on component mount
  onMounted(() => {
    debugTransactions()
    loadTransactions()
  })
</script>


<style scoped>
/* Custom modal animation, optional */
</style>
