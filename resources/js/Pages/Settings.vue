<script setup lang="ts">
import { Form, router } from '@inertiajs/vue3'
import { SettingsLayout, type Named } from '@larahome/sdk'
defineProps<{
  widget: Named & { dashboard_id: number; sensor_id: number }
  preview: boolean
  history?: Record<string, number | string>[]
  power?: number; temperature?: number
}>()
const labels: Record<string, string> = { day: 'Jour', hour: 'Heure', temp_avg: 'Moyenne (°C)', value: 'Valeur', created_at: 'Date', total: 'Détections', month: 'Mois', kwh: 'kWh', prix: 'Coût' }
function calibrate(url: string) {
  if (confirm('Envoyer la commande au volet ?')) router.post(url)
}
</script>
<template>
  <SettingsLayout :widget="widget" :preview="preview">
      <div class="panel"><h2>Volet</h2><p>{{ power ?? '—' }} W · {{ temperature ?? '—' }} °C</p>
        <div class="actions">
          <button :disabled="preview" @click="calibrate('/SSRollerShutter/calibrate/' + widget.sensor_id)">Calibrer</button>
          <button :disabled="preview" @click="calibrate('/SSRollerShutter/endstop/' + widget.sensor_id)">Fin de course</button>
        </div>
      </div>
      <Form class="panel" method="post" :action="'/SSRollerShutter/addCommande/' + widget.sensor_id">
        <label>Nom<input name="nom" required></label>
        <label>Action<select name="commande"><option value="29">Ouvrir</option><option value="30">Fermer</option></select></label><button>Créer la commande</button>
      </Form>
    <section v-if="history" class="panel overflow-auto">
      <h2>Historique</h2><p v-if="!history.length">Aucune mesure.</p>
      <table v-else><thead><tr><th v-for="key in Object.keys(history[0])" :key="key">{{ labels[key] ?? key }}</th></tr></thead>
        <tbody><tr v-for="(row,i) in history" :key="i"><td v-for="(value,key) in row" :key="key">{{ key === 'created_at' ? new Date(value).toLocaleString('fr-FR') : value }}</td></tr></tbody>
      </table>
    </section>
  </SettingsLayout>
</template>
