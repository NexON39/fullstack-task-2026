<script setup lang="ts">
import { ref } from 'vue'
import axios from 'axios'

const text = ref('')
const imageFile = ref<File | null>(null)
const isLoading = ref(false)
const errorMessage = ref('')
const generatedHtml = ref('')
const generatedJs = ref('')

function onFileChange(event: Event) {
  const target = event.target as HTMLInputElement
  imageFile.value = target.files?.[0] ?? null
}

async function submitForm() {
  if (!imageFile.value || !text.value) {
    errorMessage.value = 'Please provide both an image and text.'
    return
  }

  isLoading.value = true
  errorMessage.value = ''
  generatedHtml.value = ''
  generatedJs.value = ''

  const formData = new FormData()
  formData.append('image', imageFile.value)
  formData.append('text', text.value)

  try {
    const response = await axios.post('https://localhost/api/advertisements', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    generatedHtml.value = response.data.files['index.html']
    generatedJs.value = response.data.files['scripts.js']
  } catch (error) {
    errorMessage.value = 'Failed to generate advertisement.'
  } finally {
    isLoading.value = false
  }
}

function copyToClipboard(content: string) {
  navigator.clipboard.writeText(content)
}
</script>

<template>
  <div class="wrapper">
    <h1>Advertisement Generator</h1>

    <form @submit.prevent="submitForm">
      <div class="field">
        <label>Image</label>
        <input type="file" accept="image/*" @change="onFileChange" />
      </div>

      <div class="field">
        <label>Text</label>
        <textarea v-model="text" rows="3"></textarea>
      </div>

      <button type="submit" :disabled="isLoading">
        {{ isLoading ? 'Generating...' : 'Generate' }}
      </button>

      <p v-if="errorMessage" class="error">{{ errorMessage }}</p>
    </form>

    <div v-if="generatedHtml" class="result">
      <div class="code-block">
        <div class="code-header">
          <span>index.html</span>
          <button @click="copyToClipboard(generatedHtml)">Copy</button>
        </div>
        <pre>{{ generatedHtml }}</pre>
      </div>

      <div class="code-block">
        <div class="code-header">
          <span>scripts.js</span>
          <button @click="copyToClipboard(generatedJs)">Copy</button>
        </div>
        <pre>{{ generatedJs }}</pre>
      </div>
    </div>
  </div>
</template>

<style scoped>
.wrapper {
  max-width: 700px;
  margin: 40px auto;
  font-family: Arial, sans-serif;
}

.field {
  margin-bottom: 16px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

textarea {
  font-family: inherit;
}

.error {
  color: red;
}

.code-block {
  margin-top: 20px;
  border: 1px solid #ccc;
  border-radius: 6px;
  overflow: hidden;
}

.code-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #f5f5f5;
  padding: 8px 12px;
}

pre {
  margin: 0;
  padding: 12px;
  overflow-x: auto;
  white-space: pre-wrap;
  word-break: break-word;
}
</style>