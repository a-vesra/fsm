<?php

declare(strict_types=1);

namespace FSM;

use InvalidArgumentException;

/**
 * Class FiniteStateMachine
 *
 * A generic Finite State Machine (FSM) implementation.
 * It processes sequences of input symbols and transitions between states.
 *
 * Designed for extensibility: you can create new FSMs with different
 * states, alphabets, and transition rules.
 */
class FiniteStateMachine
{
    /** @var array List of FSM states */
    private array $states;

    /** @var array Allowed input symbols (alphabet) */
    private array $validInputs;

    /** @var string Initial state */
    private string $initialState;

    /** @var array List of accepting/final states */
    private array $finalStates;

    /** @var array Transition table [state][symbol] => nextState */
    private array $transitions;

    /** @var string Current state of the FSM */
    private string $currentState;

    /** @var string|null Next state candidate */
    private ?string $nextState = null;

    /**
     * Constructor for FiniteStateMachine.
     *
     * @param array $states List of FSM states
     * @param array $validInputs List of valid input symbols
     * @param string $initialState Initial state
     * @param array $finalStates List of accepting/final states
     * @param array $transitions Transition table [currentState][symbol] => nextState
     */
    public function __construct(
        array  $states,
        array  $validInputs,
        string $initialState,
        array  $finalStates,
        array  $transitions
    )
    {
        $this->states = $states;
        $this->validInputs = $validInputs;
        $this->initialState = $initialState;
        $this->finalStates = $finalStates;
        $this->transitions = $transitions;

        $this->validateFSM(); // validate configuration
        $this->reset();       // start in initial state
    }

    /**
     * Validate FSM configuration.
     *
     * Ensures initial state, final states, and transitions are consistent
     * with the defined states and valid inputs.
     */
    private function validateFSM(): void
    {
        if (!in_array($this->initialState, $this->states, true)) {
            throw new InvalidArgumentException("Invalid initial state: {$this->initialState}");
        }

        foreach ($this->finalStates as $fs) {
            if (!in_array($fs, $this->states, true)) {
                throw new InvalidArgumentException("Invalid final state: $fs");
            }
        }

        foreach ($this->transitions as $state => $value) {
            if (!in_array($state, $this->states, true)) {
                throw new InvalidArgumentException("Invalid transition state: $state");
            }
            foreach ($value as $symbol => $targetState) {
                if (!in_array($symbol, $this->validInputs, true)) {
                    throw new InvalidArgumentException("Invalid symbol in transition: $symbol");
                }
                if (!in_array($targetState, $this->states, true)) {
                    throw new InvalidArgumentException("Transition points to invalid state: $targetState");
                }
            }
        }
    }

    /**
     * Reset FSM to initial state.
     */
    public function reset(): void
    {
        $this->currentState = $this->initialState;
        $this->nextState = null;
    }

    /**
     * Process a string of input symbols through the FSM.
     *
     * @param string $input Input symbols from the alphabet
     *
     * @throws InvalidArgumentException if an invalid symbol is encountered
     */
    public function process(string $input): void
    {
        // handle empty string since str_split('') is empty array
        if ($input === '') {
            throw new InvalidArgumentException("Input string cannot be empty");
        }

        // Split input into characters and process each
        foreach (str_split($input) as $symbol) {
            // Validate input: must be a single '0' or '1' character
            if (!in_array($symbol, ['0', '1'], true)) {
                throw new InvalidArgumentException("Invalid input symbol: $symbol");
            }

            // Cast to int and step the FSM
            $this->step((int)$symbol);
        }
    }


    /**
     * Process a single symbol (state transition).
     *
     * @param int $symbol Input symbol
     *
     * @throws InvalidArgumentException if symbol is invalid or transition undefined
     */
    public function step(int $symbol): void
    {
        if (!in_array($symbol, $this->validInputs, true)) {
            throw new InvalidArgumentException("Invalid input symbol: $symbol");
        }

        $this->nextState = $this->transitions[$this->currentState][$symbol] ?? null;

        if ($this->nextState === null) {
            throw new InvalidArgumentException(
                "No transition defined for state {$this->currentState} with symbol $symbol"
            );
        }

        $this->currentState = $this->nextState;
    }

    /**
     * Get current FSM state.
     */
    public function getCurrentState(): string
    {
        return $this->currentState;
    }
}
