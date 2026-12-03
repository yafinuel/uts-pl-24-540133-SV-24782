<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { api } from '@/lib/api'
import type { RestockPlan } from '@/types'
import { toast } from 'vue-sonner'
import ConfirmDialog from '@/components/ConfirmDialog.vue'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Skeleton } from '@/components/ui/skeleton'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import { Trash2 } from '@lucide/vue'

const plans = ref<RestockPlan[]>([])
const loading = ref(false)
const loadError = ref(false)
const deleteOpen = ref(false)
const deleteTarget = ref<RestockPlan | null>(null)
const deleteLoading = ref(false)

async function loadPlans() {
  loading.value = true
  loadError.value = false
  try {
    const res = await api.get<{ data: RestockPlan[] }>('/restock-plans')
    plans.value = res.data
  } catch {
    loadError.value = true
  } finally {
    loading.value = false
  }
}

function openDelete(plan: RestockPlan) {
  deleteTarget.value = plan
  deleteOpen.value = true
}

async function confirmDelete() {
  if (!deleteTarget.value) return
  deleteLoading.value = true
  try {
    await api.delete(`/restock-plans/${deleteTarget.value.id}`)
    toast('Rencana restock berhasil dihapus')
    deleteOpen.value = false
    await loadPlans()
  } catch (err: unknown) {
    const e = err as { message?: string }
    toast.error(e.message ?? 'Gagal menghapus rencana restock')
    deleteOpen.value = false
  } finally {
    deleteLoading.value = false
  }
}

onMounted(loadPlans)
</script>

<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-xl font-semibold">Rencana Restock</h1>
        <p class="text-sm text-muted-foreground">
          Daftar prioritas pembelian produk dengan stok menipis (&lt; 10).
        </p>
      </div>
      <Badge :variant="plans.length >= 5 ? 'destructive' : 'secondary'">
        {{ plans.length }} / 5 Slot Terpakai
      </Badge>
    </div>

    <div v-if="loading" class="space-y-2">
      <Skeleton v-for="i in 4" :key="i" class="h-12 w-full" />
    </div>

    <div v-else-if="loadError" class="text-center py-8 text-muted-foreground">
      <p>Gagal memuat daftar rencana restock.</p>
      <Button variant="outline" class="mt-2" @click="loadPlans">Coba lagi</Button>
    </div>

    <div v-else-if="plans.length === 0" class="text-center py-8 text-muted-foreground">
      <p>Belum ada rencana restock aktif. Tambahkan dari halaman Produk.</p>
    </div>

    <div v-else class="overflow-x-auto">
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>SKU</TableHead>
            <TableHead>Nama Produk</TableHead>
            <TableHead>Stok Saat Ini</TableHead>
            <TableHead>Target Beli</TableHead>
            <TableHead>Catatan</TableHead>
            <TableHead class="w-20">Aksi</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-for="plan in plans" :key="plan.id" class="hover:bg-accent">
            <TableCell class="font-mono text-sm">{{ plan.product.sku }}</TableCell>
            <TableCell>{{ plan.product.name }}</TableCell>
            <TableCell>
              <Badge v-if="plan.product.stock === 0" variant="destructive">Habis</Badge>
              <span v-else>{{ plan.product.stock }}</span>
            </TableCell>
            <TableCell class="font-semibold">{{ plan.target_qty }}</TableCell>
            <TableCell class="text-muted-foreground">{{ plan.notes ?? '-' }}</TableCell>
            <TableCell>
              <button
                class="hover:text-destructive transition-colors"
                title="Hapus rencana restock"
                @click="openDelete(plan)"
              >
                <Trash2 class="w-4 h-4" />
              </button>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>
  </div>

  <ConfirmDialog
    v-model:open="deleteOpen"
    title="Hapus Rencana Restock"
    :description="`Hapus rencana restock untuk ${deleteTarget?.product.name}?`"
    :loading="deleteLoading"
    @confirm="confirmDelete"
  />
</template>
