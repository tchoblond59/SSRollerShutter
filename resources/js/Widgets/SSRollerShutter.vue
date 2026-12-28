<script setup lang="ts">
import { ArrowDown, ArrowUp, Square } from '@lucide/vue'
import { computed, ref, watch } from 'vue'
import { useDevice, useDeviceAction } from '@larahome/sdk'
const item = useDevice()
const { busy, can, execute } = useDeviceAction()
const level = ref(item.value.value ?? 0)
watch(() => [item.value.value, busy.value], () => { level.value = item.value.value ?? 0 })
const shutter = computed(() => item.value.value == null ? 'Inconnu' : level.value === 0 ? 'Ouvert' : level.value === 100 ? 'Fermé' : 'Fermé à ' + level.value + ' %')
</script>
<template>
    <div class="my-auto flex items-center justify-between gap-2 py-3">
      <svg viewBox="0 0 72 56" width="68" height="54" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <rect x="7" y="4" width="58" height="46" rx="3" fill="#d9eee9"/>
        <circle cx="47" cy="22" r="7" fill="#f3c469" stroke="none"/>
        <path d="M10 40 27 25 40 38 51 31 63 42V49H10Z" fill="#86b9aa" stroke="none"/>
        <path d="M36 9V50M3 51H69"/>
        <rect x="7" y="4" width="58" :height="7+level*.38" rx="2" fill="#397169"/>
        <path v-for="n in Math.floor(level/13)" :key="n" :d="'M10 '+(7+n*5)+'h52'" stroke="#abcac0" stroke-width="1"/>
      </svg>
      <span class="text-sm font-bold">{{ shutter }}</span>
    </div>
    <input v-model.number="level" type="range" min="0" max="100" step="1" :aria-valuetext="level + ' %'" :disabled="!can('position')" class="w-full cursor-pointer accent-teal-900" :aria-label="'Fermeture ' + item.name" @change="execute('position', { value: level })">
    <div class="controls">
      <button v-for="(symbol, key) in { open: ArrowUp, stop: Square, close: ArrowDown }" :key="key" :disabled="!can(key)" :aria-label="({open:'Ouvrir',stop:'Stop',close:'Fermer'}[key]) + ' ' + item.name" @click="execute(key)"><component :is="symbol" :size="key === 'stop' ? 14 : 18"/></button>
    </div>
</template>

<style scoped>
.controls { display:flex; gap:5px; margin-top:.8rem }
.controls button { display:grid;place-items:center;flex:1;background:#eef3f0;padding:10px;border-radius:10px }
.controls button:hover { background:#d3e6df }
</style>
