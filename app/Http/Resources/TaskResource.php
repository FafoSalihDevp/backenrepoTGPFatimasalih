<?php

    namespace App\Http\Resources;

    use Illuminate\Http\Request;
    use Illuminate\Http\Resources\Json\JsonResource;

    class TaskResource extends JsonResource
    {
        /**

        * @return array<string, mixed>
        */
        public function toArray(Request $request): array
        {
            return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'is_completed'  => (bool)$this->is_completed,
            'status'      => $this->is_completed ? 'completed' : 'pending', 
            'priority'    => [
                'level' => $this->priority,
                'label' => $this->getPriorityLabel($this->priority), 
            ],
            'due'         => [
                'date' => optional($this->due_date)?->format('Y-m-d'),
                'time' => optional($this->due_time)?->format('H:i'),

            ],
            'is_recurring' => (bool)$this->is_recurring,
        
        ];
        }   

        private function getPriorityLabel($priority) {
        return match($priority) {
            1 => 'Low',
            2 => 'Medium',
            3 => 'High',
        };
    }
    }
