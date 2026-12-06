<template>
  <div 
    class="ticket-stat-card"
    :class="type"
  >
    <div 
      class="icon-box"
      :class="type"
    >
      <span class="icon">$</span> 
    </div>
    
    <div class="stat-content">
      <div class="stat-count">{{ count }}+</div>
      <div class="stat-label">{{ label }}</div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  count: {
    type: [Number, String],
    required: true
  },
  label: {
    type: String,
    required: true
  },
  type: {
    type: String,
    default: 'new',
    validator: (value) => ['new', 'opened', 'pending', 'closed'].includes(value)
  }
})
</script>






<style scoped>
.ticket-stat-card {
  background: white;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
  border: none;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: relative;
  transition: all 0.2s ease;
  height: 100%;
  flex-direction: row;
  text-align: left;
  width: 250px;          /* 👈 تقليل العرض */
  max-width: 100%;       /* 👈 الحفاظ على التناسب في الشاشات الصغيرة */
}


.ticket-stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
}

.ticket-stat-card::after {
  content: '';
  position: absolute;
  left: 0; /* بدلاً من right */
  top: 0;
  bottom: 0;
  width: 4px;
  border-radius: 12px 0 0 12px; /* تعديل الاتجاه */
}

.ticket-stat-card.new::after {
  background-color: #2196f3;
}

.ticket-stat-card.opened::after {
  background-color: #4caf50;
}

.ticket-stat-card.pending::after {
  background-color: #ffc107;
}

.ticket-stat-card.closed::after {
  background-color: #f44336;
}

.icon-box {
  width: 50px;
  height: 50px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  font-weight: bold;
  flex-shrink: 0;
}
.icon {
  font-size: 30px;
}

.icon-box.new {
  background-color: #e3f2fd;
  color: #2196f3;
}

.icon-box.opened {
  background-color: #e8f5e9;
  color: #4caf50;
}

.icon-box.pending {
  background-color: #fff8e1;
  color: #ffc107;
}

.icon-box.closed {
  background-color: #ffebee;
  color: #f44336;
}

.stat-content {
  flex: 1;
  margin-left: 16px;
}

.stat-count {
  font-size: 1.5rem;
  font-weight: 700;
  color: #2c3e50;
  line-height: 1.2;
  margin-bottom: 4px;
}

.stat-label {
  font-size: 0.875rem;
  color: #6c757d;
  font-weight: 500;
  white-space: nowrap;
}

@media (max-width: 768px) {
  .ticket-stat-card {
    padding: 1.25rem;
  }

  .stat-count {
    font-size: 1.25rem;
  }

  .stat-label {
    font-size: 0.8rem;
  }
}
</style>
