<?php

namespace Eweaver\JobQueue\Contracts;

interface JobInterface
{
    /**
     * Execute the job logic.
     *
     * @return void
     */
    public function handle(): void;
}
