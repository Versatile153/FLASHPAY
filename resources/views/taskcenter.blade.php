@extends('layouts.app')

@section('title', 'FlashPay · Task Center')
@section('description', 'FlashPay – Complete tasks and earn rewards. Invite investors and earn bonuses.')
@section('keywords', 'FlashPay, task center, rewards, invite, investors, bonuses')

@push('styles')
<style>
  /* ===== TASK CENTER STYLES ===== */
  .task-page {
    padding: 0 0 80px 0;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 28px 28px 0 0;
    margin-top: -25px;
    backdrop-filter: blur(10px);
    min-height: 300px;
  }

  .task-content {
    padding: 20px 16px 0;
  }

  /* ===== TOP BAR ===== */
  .topbar {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 18px;
    color: #0B001A;
    font-weight: 600;
    padding: 8px 4px 0;
  }

  .topbar .back {
    font-size: 24px;
    cursor: pointer;
    color: #4A1A96;
    transition: 0.3s;
    text-decoration: none;
  }

  .topbar .back:hover {
    color: #8B5CF6;
    transform: scale(1.1);
  }

  .topbar h2 {
    font-size: 22px;
    font-weight: 700;
    color: #0B001A;
    margin: 0;
  }

  /* ===== HEADER ===== */
  .header {
    background: linear-gradient(135deg, #1A0736, #4A1A96);
    border-radius: 20px;
    padding: 22px 20px;
    text-align: center;
    color: #fff;
    font-size: 28px;
    font-weight: 300;
    margin-bottom: 18px;
    position: relative;
    overflow: hidden;
  }

  .header::before {
    content: "";
    position: absolute;
    top: -50%;
    right: -20%;
    width: 150px;
    height: 150px;
    background: rgba(139, 92, 246, 0.1);
    border-radius: 50%;
  }

  .header::after {
    content: "";
    position: absolute;
    bottom: -40%;
    left: -15%;
    width: 120px;
    height: 120px;
    background: rgba(139, 92, 246, 0.08);
    border-radius: 50%;
  }

  .header .header-icon {
    font-size: 32px;
    color: #8B5CF6;
    margin-bottom: 4px;
    display: block;
    position: relative;
    z-index: 1;
  }

  .header h1 {
    font-size: 28px;
    font-weight: 600;
    color: #fff;
    position: relative;
    z-index: 1;
  }

  .header p {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.6);
    margin-top: 2px;
    position: relative;
    z-index: 1;
  }

  /* ===== REWARD CARD ===== */
  .reward-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 20px;
    text-align: center;
    margin-bottom: 18px;
    box-shadow: 0 2px 12px rgba(15, 3, 34, 0.06);
    border: 1px solid rgba(139, 92, 246, 0.08);
  }

  .reward-card h4 {
    font-weight: 400;
    margin-bottom: 6px;
    color: #666;
    font-size: 14px;
  }

  .reward-card h2 {
    font-size: 38px;
    font-weight: 700;
    color: #0B001A;
  }

  .reward-card h2 .currency {
    color: #8B5CF6;
  }

  .reward-card h2 .amount {
    color: #0B001A;
  }

  /* ===== TASK CARD ===== */
  .task-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 18px 16px;
    margin-bottom: 16px;
    box-shadow: 0 2px 12px rgba(15, 3, 34, 0.06);
    border: 1px solid rgba(139, 92, 246, 0.08);
    transition: 0.3s ease;
  }

  .task-card:hover {
    box-shadow: 0 4px 20px rgba(139, 92, 246, 0.08);
  }

  .task-title {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 14px;
    flex-wrap: wrap;
  }

  .level-badge {
    background: linear-gradient(135deg, #8B5CF6, #4A1A96);
    color: #fff;
    padding: 4px 18px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 14px;
    white-space: nowrap;
    flex-shrink: 0;
  }

  .task-title .task-desc {
    font-size: 15px;
    color: #333;
    line-height: 1.4;
  }

  .task-title .task-desc .highlight-text {
    color: #8B5CF6;
    font-weight: 600;
  }

  /* ===== STATS ===== */
  .stats {
    display: flex;
    justify-content: space-between;
    text-align: center;
    margin-bottom: 14px;
    background: #f8f6ff;
    border-radius: 12px;
    padding: 12px 8px;
  }

  .stats .stat-item {
    flex: 1;
  }

  .stats h3 {
    font-size: 28px;
    font-weight: 600;
    color: #0B001A;
  }

  .stats h3 .stat-number {
    color: #0B001A;
  }

  .stats p {
    font-size: 13px;
    color: #888;
    margin: 0;
  }

  /* ===== PROGRESS BAR ===== */
  .progress-wrapper {
    margin-bottom: 14px;
  }

  .progress-label {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    color: #666;
    margin-bottom: 4px;
  }

  .progress-label .percent {
    color: #8B5CF6;
    font-weight: 600;
  }

  .progress-track {
    height: 10px;
    background: #e8e4f0;
    border-radius: 30px;
    overflow: hidden;
  }

  .progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, #8B5CF6, #4A1A96);
    border-radius: 30px;
    transition: width 0.8s ease;
  }

  /* ===== STATUS BUTTON ===== */
  .task-status {
    width: 100%;
    border: none;
    padding: 12px;
    border-radius: 30px;
    font-size: 15px;
    font-weight: 600;
    cursor: default;
    transition: 0.3s;
    text-align: center;
  }

  .task-status.in-progress {
    background: #f0edf5;
    color: #4A1A96;
  }

  .task-status.completed {
    background: linear-gradient(135deg, #8B5CF6, #4A1A96);
    color: #fff;
  }

  .task-status.locked {
    background: #f0edf5;
    color: #aaa;
  }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 480px) {
    .task-content { padding: 16px 14px 0; }
    .topbar h2 { font-size: 20px; }
    .topbar .back { font-size: 22px; }
    .header { padding: 18px 16px; border-radius: 16px; }
    .header h1 { font-size: 24px; }
    .header .header-icon { font-size: 28px; }
    .reward-card h2 { font-size: 32px; }
    .reward-card { padding: 16px; }
    .task-card { padding: 16px 14px; }
    .task-title .task-desc { font-size: 14px; }
    .stats h3 { font-size: 24px; }
    .stats p { font-size: 12px; }
    .level-badge { font-size: 12px; padding: 3px 14px; }
    .task-status { font-size: 14px; padding: 10px; }
  }

  @media (max-width: 360px) {
    .task-content { padding: 12px 10px 0; }
    .topbar h2 { font-size: 18px; }
    .header h1 { font-size: 20px; }
    .reward-card h2 { font-size: 28px; }
    .stats h3 { font-size: 20px; }
    .stats { padding: 8px 4px; }
    .task-title { flex-direction: column; gap: 6px; }
    .task-title .task-desc { font-size: 13px; }
    .level-badge { align-self: flex-start; }
  }
</style>
@endpush

@section('content')
<div class="task-page">
  <div class="task-content">
    <!-- Top Bar -->
    <div class="topbar">
      <a href="{{ route('dashboard') }}" class="back">
        <i class="fas fa-arrow-left"></i>
      </a>
      <h2>Task Center</h2>
    </div>

    <!-- Header -->
    <div class="header">
      <span class="header-icon"><i class="fas fa-tasks"></i></span>
      <h1>Task Center</h1>
      <p>Complete tasks and earn rewards</p>
    </div>

    <!-- Reward Card -->
    <div class="reward-card">
      <h4>Cumulative rewards</h4>
      <h2>
        <span class="currency">₦</span>
        <span class="amount" id="totalReward">0</span>
      </h2>
    </div>

    <!-- Tasks Container -->
    <div id="tasks"></div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  (function() {
    // ===== TASK DATA =====
    const tasks = [
      {
        level: "Lv1",
        target: 3,
        current: 0,
        reward: "1,500",
        description: "Invite 3 Level 1 investors to get:"
      },
      {
        level: "Lv2",
        target: 10,
        current: 0,
        reward: "5,000",
        description: "Invite 10 Level 1 investors to get:"
      },
      {
        level: "Lv3",
        target: 30,
        current: 0,
        reward: "10,000",
        description: "Invite 30 Level 1 investors to get:"
      }
    ];

    const container = document.getElementById("tasks");
    const totalRewardEl = document.getElementById("totalReward");

    let totalReward = 0;

    // ===== RENDER TASKS =====
    tasks.forEach((task, index) => {
      const percent = Math.min((task.current / task.target) * 100, 100);
      const isCompleted = task.current >= task.target;
      const statusText = isCompleted ? 'Completed' : 'In Progress';
      const statusClass = isCompleted ? 'completed' : 'in-progress';

      // Add reward to total if completed
      if (isCompleted) {
        totalReward += parseInt(task.reward.replace(/,/g, ''));
      }

      const taskHTML = `
        <div class="task-card" data-task="${index}">
          <div class="task-title">
            <span class="level-badge">${task.level}</span>
            <span class="task-desc">
              ${task.description}
              <span class="highlight-text">₦ ${task.reward}</span>
            </span>
          </div>

          <div class="stats">
            <div class="stat-item">
              <h3><span class="stat-number">${task.current}</span></h3>
              <p>Current</p>
            </div>
            <div class="stat-item">
              <h3><span class="stat-number">${task.target}</span></h3>
              <p>Target</p>
            </div>
            <div class="stat-item">
              <h3><span class="stat-number">${task.current}/${task.target}</span></h3>
              <p>Progress</p>
            </div>
          </div>

          <div class="progress-wrapper">
            <div class="progress-label">
              <span>Progress</span>
              <span class="percent">${Math.round(percent)}%</span>
            </div>
            <div class="progress-track">
              <div class="progress-fill" style="width: ${percent}%;"></div>
            </div>
          </div>

          <button class="task-status ${statusClass}" ${isCompleted ? 'disabled' : ''}>
            ${isCompleted ? '✅ Completed' : '⏳ In Progress'}
          </button>
        </div>
      `;

      container.insertAdjacentHTML('beforeend', taskHTML);
    });

    // Update total reward
    totalRewardEl.textContent = totalReward.toLocaleString();

    // ===== TASK CARD INTERACTIONS =====
    const taskCards = document.querySelectorAll('.task-card');
    taskCards.forEach(card => {
      // Add click effect
      card.addEventListener('click', function(e) {
        // Don't trigger if clicking the button
        if (e.target.tagName === 'BUTTON') return;
        // Subtle highlight effect
        this.style.transition = '0.2s';
        this.style.boxShadow = '0 4px 20px rgba(139, 92, 246, 0.12)';
        setTimeout(() => {
          this.style.boxShadow = '0 2px 12px rgba(15, 3, 34, 0.06)';
        }, 300);
      });
    });

  })();
</script>
@endpush