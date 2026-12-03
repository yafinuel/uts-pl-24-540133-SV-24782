<script setup lang="ts">
import { ref, watch } from 'vue'
import { api } from '@/lib/api'
import type { Product } from '@/types'
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogFooter,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Button } from '@/components/ui/button'

const props = defineProps<{
  open: boolean
  product: Product | null
}>()

const emit = defineEmits<{
  'update:open': [value: boolean]
  saved: []
}>()

const targetQty = ref(10)
const notes = ref('')
const loading = ref(false)
const errorMessage = ref('')

watch(
  () => props.open,
  (val) => {
    if (val) {
      targetQty.value = 10
      notes.value = ''
      errorMessage.value = ''
    }
  },
)

async function save() {
  if (!props.product) return
  loading.value = true
  errorMessage.value = ''

  try {
    await api.post('/restock-plans', {
      product_id: props.product.id,
      target_qty: targetQty.value,
      notes: notes.value.trim() || null,
    })
    emit('update:open', false)
    emit('saved')
  } catch (err: unknown) {
    const e = err as { message?: string }
    errorMessage.value = e.message ?? 'Gagal menambahkan rencana restock.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <Dialog :open="open" @update:open="emit('update:open', $event)">
    <DialogContent class="max-w-md">
      <DialogHeader>
        <DialogTitle>Tambah Rencana Restock</DialogTitle>
      </DialogHeader>

      <div v-if="product" class="space-y-4 py-2">
        <div class="rounded-md border p-3 text-sm bg-muted/40">
          <div class="font-medium">{{ product.name }}</div>
          <div class="text-muted-foreground">
            SKU: {{ product.sku }} · Stok saat ini: <strong>{{ product.stock }}</strong>
          </div>
        </div>

        <div class="space-y-1.5">
          <Label for="target-qty">Target Jumlah Beli</Label>
          <Input
            id="target-qty"
            v-model.number="targetQty"
            type="number"
            min="1"
            placeholder="Contoh: 20"
          />
        </div>

        <div class="space-y-1.5">
          <Label for="restock-notes">Catatan (Opsional)</Label>
          <Input
            id="restock-notes"
            v-model="notes"
            maxlength="255"
            placeholder="Contoh: Beli ke Supplier Jaya"
          />
        </div>

        <p v-if="errorMessage" class="text-sm text-destructive font-medium">
          {{ errorMessage }}
        </p>
      </div>

      <DialogFooter>
        <Button variant="outline" :disabled="loading" @click="emit('update:open', false)">
          Batal
        </Button>
        <Button :disabled="loading" @click="save">
          {{ loading ? 'Menyimpan...' : 'Simpan Rencana' }}
        </Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>
